# TODO - SỬA PROJECT SHOPQUANAO LARAVEL
Project đã tốt, chỉ cần fix encoding + optimize nhỏ.

## ✅ 1. TẠO TODO.md [HOÀN THÀNH]

## ✅ 2. FIX ENCODING HOME CONTROLLER
- [x] Edit app/Http/Controllers/HomeController.php - **HOÀN THÀNH**
  - Replace "SÃƒÂ¡Ã‚ÂºÃ‚Â£n" → "Sản"
  - "phÃƒÂ¡Ã‚ÂºÃ‚Â©m" → "phẩm" 
  - Test tiếng Việt hiển thị đúng

## ⏳ 3. KIỂM TRA & FIX CÁC CONTROLLERS KHÁC  
- [ ] KhachHangController.php
- [ ] AdminController.php  
- [ ] Các controller còn lại (*.php chứa tiếng Việt)

## ⏳ 4. OPTIMIZE CART VALIDATION
- [ ] HomeController: Add stock check realtime
- [ ] Add AJAX routes cho cart update

## ⏳ 5. POLISH UI/JS
- [ ] Fix lang dropdown conflict
- [ ] Mobile carousel responsive
- [ ] Image lazy loading

## ⏳ 6. PERFORMANCE & SECURITY
- [ ] Add DB indexes (slug, danh muc)
- [ ] Cache mega-menu data
- [ ] Rate limit login

## ⏳ 7. TEST & COMPLETE
```
php artisan migrate:fresh --seed
php artisan serve
```
Test full flow: Home → Cart → Checkout → Admin

**Current status: BƯỚC 2** - Sửa HomeController
```
Estimated time: 15 phút
```
