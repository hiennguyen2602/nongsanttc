# Nông Sản TTC

Ứng dụng Laravel triển khai bằng Docker Compose. Các thành phần chạy tách riêng theo nhiệm vụ, dùng volume lưu dữ liệu và mạng nội bộ cho kết nối dịch vụ.

## Kiến trúc Compose

Compose khởi chạy **6 container**:

1. `web`: Nginx phục vụ HTTP và file tĩnh, chuyển PHP requests đến `app`.
2. `app`: PHP-FPM chạy Laravel.
3. `scheduler`: tiến trình Laravel scheduler.
4. `worker`: xử lý email và các queued jobs qua Redis.
5. `db`: MySQL 8.4.
6. `redis`: queue, cache và session; bật AOF và lưu dữ liệu trong volume.

Các container `web`, `app`, `scheduler`, `worker` dùng chung một image PHP/app hoặc web image được build từ cùng mã nguồn. MySQL và Redis không publish cổng ra máy chủ. Chỉ Nginx publish cổng `127.0.0.1:APP_PORT`, mặc định là `8080`, để reverse proxy trên máy chủ kết nối tới.

PHP-FPM dùng PHP 8.5.12, đã bao gồm bản vá cho CVE-2026-109618 và CVE-2026-109619.

Tách tiến trình giúp có thể tăng số PHP app hoặc worker độc lập trên một máy chủ. Nginx phân giải địa chỉ service `app` động để theo kịp thay đổi container. Compose vẫn chỉ điều phối trên một máy chủ; multi-host/HA cần load balancer và dịch vụ dữ liệu dùng chung hoặc managed.

## Phát triển local với Docker

Khởi động môi trường local một lần từ PowerShell tại thư mục dự án:

```powershell
.\dc-local.ps1
```

Compose development mount source vào các container PHP/Nginx và chạy Vite HMR trên cổng `5173`. Khi stack đang chạy, thay đổi Blade/PHP được app đọc trực tiếp; thay đổi JS/CSS được Vite theo dõi và trình duyệt cập nhật mà không cần build lại image. Chỉ cần chạy lại script nếu dừng stack hoặc thay đổi dependency npm; script không chạy migration.

Development overlay này chỉ dùng local. `dc-prod` chỉ nạp `compose.yaml` và `compose.prod.yaml`, không nạp `compose.dev.yaml`.

## Triển khai chung VPS với Manager Stock

Nongsanttc chạy bằng Compose project và Git clone riêng, dùng network nội bộ riêng cho `app`, MySQL và Redis. Chỉ `web` nối thêm vào network external `manager-stock_default` với alias `nongsanttc-web`; Manager Stock là Nginx public duy nhất và proxy `ttc.dinhhien.name.vn` tới `http://nongsanttc-web:8080`. TLS kết thúc tại Nginx Manager Stock; Nongsanttc không chiếm cổng host 80/443, không chứa certificate và không chạy Certbot. Ví dụ dùng Ubuntu 22.04/24.04 và thư mục `/var/www/nongsanttc`.

### 1. Chuẩn bị VPS và clone độc lập

Trỏ DNS `ttc.dinhhien.name.vn` về IP VPS. Cài Docker Engine và Docker Compose plugin theo [hướng dẫn chính thức](https://docs.docker.com/engine/install/). Chỉ Manager Stock cần public cổng 80/443; không mở cổng MySQL `3306`, Redis `6379` hoặc web Nongsanttc ra host.

Clone Nongsanttc vào thư mục riêng, không đặt thành thư mục con untracked trong repository Manager Stock. `dc-prod deploy` chạy `git pull --ff-only` từ clone này nên remote phải trỏ đúng repository Nongsanttc:

```sh
sudo mkdir -p /var/www/nongsanttc
sudo chown "$USER":"$USER" /var/www/nongsanttc
git clone https://github.com/hiennguyen2602/nongsanttc.git /var/www/nongsanttc
cd /var/www/nongsanttc
chmod +x dc-prod
git remote -v
```

Nếu repository riêng tư, thiết lập SSH deploy key trước khi clone. Khi source đã có trên VPS, các lần sau chỉ cần `cd /var/www/nongsanttc`.

Network Docker `manager-stock_default` phải tồn tại trước khi khởi động Nongsanttc. Dùng `./dc-prod` cho các thao tác production; không chạy Compose chỉ với `compose.yaml` vì như vậy sẽ bỏ qua cấu hình production và external network.

### 2. Tạo và cấu hình production

```sh
./dc-prod init
nano .env
nano docker/app/nginx.production.conf
```

`init` chỉ tạo `.env` và `docker/app/nginx.production.conf` nếu file tương ứng chưa tồn tại, không ghi đè cấu hình hiện có. Cả hai file production trên VPS được ignore bởi Git; không thay thế `.env`, `APP_KEY`, credentials hay volumes khi deploy. Cấu hình `.env` tối thiểu như sau:

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://ttc.dinhhien.name.vn

DB_DATABASE=nongsanttc
DB_USERNAME=nongsanttc
DB_PASSWORD=mat-khau-database-rieng
DB_ROOT_PASSWORD=mat-khau-root-mysql-rieng
REDIS_PASSWORD=mat-khau-redis-rieng
```

Tạo mật khẩu riêng, dài và ngẫu nhiên (mỗi mật khẩu chạy lệnh một lần):

```sh
openssl rand -hex 32
```

Không dùng các giá trị mẫu trong `.env.example`, không commit `.env`, và giữ nguyên `APP_KEY` khi cập nhật hoặc khi ứng dụng đã có dữ liệu. Cấu hình SMTP nếu cần gửi email.

Trong `docker/app/nginx.production.conf`, dùng domain `ttc.dinhhien.name.vn`. Cấu hình này chỉ lắng nghe HTTP nội bộ trên cổng `8080`, phục vụ Laravel và `/healthz`; không thêm redirect HTTPS hoặc TLS certificate. `HTTPS on` được đặt cho FastCGI để Laravel sinh URL HTTPS qua kết nối HTTP nội bộ. Laravel cũng trust forwarded headers từ reverse proxy.

Nếu đang có deployment Nongsanttc cũ, `init` sẽ không ghi đè Nginx config đang có. Trước khi deploy, cập nhật thủ công file ignored đó để khớp `docker/app/nginx.production.conf.example` (một server HTTP cổng 8080, không redirect HTTPS/TLS); giữ nguyên `.env`, `APP_KEY` và volumes.

### 3. Tạo key và cấu hình TLS tại Manager Stock

Tạo Laravel key, sau đó chép giá trị được in ra vào `APP_KEY=` trong `.env`:

```sh
./dc-prod build
./dc-prod run --rm --no-deps --entrypoint php app artisan key:generate --show
```

Chép key vào `APP_KEY=` trong `.env`. Không tạo key mới cho lần deploy tiếp theo.

Manager Stock cần được cấu hình domain `ttc.dinhhien.name.vn` với upstream `nongsanttc-web:8080`, truyền nguyên Host và forwarded headers (đặc biệt `X-Forwarded-Proto: https`), và quản lý certificate/TLS tại Nginx của Manager Stock. Network external phải được tạo bởi stack Manager Stock trước lần deploy Nongsanttc đầu tiên.

### 4. Deploy lần đầu

Đảm bảo `.env` đã cấu hình production, `APP_KEY` đã có và network `manager-stock_default` đang tồn tại. Sau đó chạy:

```sh
./dc-prod deploy
```

Lệnh này chạy `git pull --ff-only` từ remote Nongsanttc, build image, khởi động MySQL/Redis, chạy migration rồi đưa service lên. Cấu hình production không publish cổng host; chỉ `web` tham gia thêm `manager-stock_default`. MySQL và Redis chỉ ở network riêng của Nongsanttc và không publish port. Dữ liệu volumes được giữ nguyên.

```sh
./dc-prod ps
./dc-prod exec web wget -q -O - http://127.0.0.1:8080/healthz
curl -I https://ttc.dinhhien.name.vn
```

### 5. Seed và lệnh quản trị

Chỉ trên database mới, nếu cần tạo dữ liệu khởi tạo:

```sh
./dc-prod seed
```

`DatabaseSeeder` tạo tài khoản quản trị mặc định; đổi mật khẩu ngay sau khi đăng nhập và không chạy seed lại trên database đang dùng vì `AdminSeeder` có thể đặt lại mật khẩu.

Các lệnh thường dùng:

```sh
./dc-prod ps
./dc-prod logs -f web app worker scheduler
./dc-prod exec app php artisan migrate:status
./dc-prod migrate
```

Laravel ghi log ra `stderr` trong Docker để Docker thu thập, không phụ thuộc quyền ghi vào `storage/logs`. Xem log bằng `./dc-prod logs -f app worker scheduler`.

Lệnh `migrate` chạy migration một lần với `--force`. Trước khi chuyển dữ liệu từ hệ thống cũ, backup và import database vào MySQL trên VPS; volume mới không tự chứa dữ liệu bên ngoài.

## Cập nhật và mở rộng

- Các lần cập nhật sau: backup dữ liệu trước, rồi dùng cùng một lệnh deploy:

  ```sh
  cd /var/www/nongsanttc
  ./dc-prod deploy
  ```

  Lệnh deploy luôn build image vì source Laravel được đóng gói trong image. Thiết kế migration tương thích với phiên bản đang chạy nếu cần triển khai không gián đoạn.
- Có thể tăng PHP app và worker trên cùng máy chủ khi tải tăng:

  ```sh
  ./dc-prod up -d --scale app=3 --scale worker=2
  ```

  Chỉ scale worker sau khi theo dõi tải database/Redis và thời gian xử lý job. Scheduler nên chạy một replica.
- `./dc-prod down` giữ dữ liệu. **Không dùng `./dc-prod down -v` trên production** vì lệnh đó xóa cả database, Redis, uploads và storage.
- Redis persistence hữu ích cho queued jobs, nhưng không thay backup. Sao lưu MySQL định kỳ và lưu bản sao ngoài máy chủ:

  ```sh
  ./dc-prod exec -T db sh -c 'exec mysqldump --single-transaction -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" "$MYSQL_DATABASE"' > backup.sql
  ```

- `app-storage` và `app-uploads` là Docker volumes; đưa chúng vào kế hoạch backup. Khi cần chạy nhiều máy chủ, chuyển ảnh upload sang object storage tương thích S3, dùng database/Redis managed hoặc dịch vụ chia sẻ phù hợp, và bổ sung monitoring/restore drills. Docker Compose tự nó không cung cấp HA đa máy chủ.
