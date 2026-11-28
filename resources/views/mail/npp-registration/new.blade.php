@component('mail::message')
# Có đăng ký Nhà phân phối mới

**Họ tên:** {{ $registration->name }}  
**Điện thoại / Zalo:** {{ $registration->phone }}  
**Công ty / cửa hàng:** {{ $registration->company ?: 'Không cung cấp' }}  
**Tỉnh/thành:** {{ $registration->province }}  
**Kênh bán:** {{ $registration->sales_channel }}  
**Nhu cầu:** {{ $registration->need }}  
**Ghi chú:** {{ $registration->notes ?: 'Không có' }}

@component('mail::button', ['url' => $registrationUrl])
Xem đăng ký trong quản trị
@endcomponent

{{ config('app.name') }}
@endcomponent
