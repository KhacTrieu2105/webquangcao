<?php

namespace Database\Seeders;

use App\Models\AdvertisingAvailability;
use App\Models\AdvertisingBoard;
use App\Models\AdvertisingImage;
use App\Models\AdvertisingPrice;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Permission;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Review;
use App\Models\Role;
use App\Models\SellerProfile;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Roles & Permissions
        $adminRole = Role::firstOrCreate(['slug' => 'admin'], ['name' => 'Quản trị viên', 'description' => 'Toàn quyền quản trị hệ thống']);
        $sellerRole = Role::firstOrCreate(['slug' => 'seller'], ['name' => 'Đối tác / Người bán', 'description' => 'Đăng bán và cho thuê vị trí quảng cáo']);
        $customerRole = Role::firstOrCreate(['slug' => 'customer'], ['name' => 'Khách hàng', 'description' => 'Tìm kiếm và đặt thuê biển quảng cáo']);

        $perms = [
            ['slug' => 'boards.manage', 'name' => 'Quản lý biển quảng cáo', 'group' => 'boards'],
            ['slug' => 'boards.approve', 'name' => 'Duyệt biển quảng cáo', 'group' => 'boards'],
            ['slug' => 'orders.manage', 'name' => 'Quản lý đơn hàng', 'group' => 'orders'],
            ['slug' => 'users.manage', 'name' => 'Quản lý người dùng', 'group' => 'users'],
            ['slug' => 'content.manage', 'name' => 'Quản lý nội dung', 'group' => 'content'],
            ['slug' => 'settings.manage', 'name' => 'Cài đặt hệ thống', 'group' => 'system'],
        ];
        foreach ($perms as $p) {
            $perm = Permission::firstOrCreate(['slug' => $p['slug']], $p);
            $adminRole->permissions()->syncWithoutDetaching([$perm->id]);
        }

        // 2. Users
        $admin = User::firstOrCreate(['email' => 'admin@admarket.vn'], [
            'role_id' => $adminRole->id,
            'name' => 'Nguyễn Quản Trị',
            'phone' => '0901000001',
            'password' => Hash::make('Admin@123'),
            'province' => 'TP. Hồ Chí Minh',
            'district' => 'Quận 1',
            'status' => 'active',
        ]);

        $seller1 = User::firstOrCreate(['email' => 'seller@admarket.vn'], [
            'role_id' => $sellerRole->id,
            'name' => 'Trần Minh Đối Tác',
            'phone' => '0902000002',
            'password' => Hash::make('Seller@123'),
            'province' => 'TP. Hồ Chí Minh',
            'district' => 'Quận 1',
            'address' => '123 Nguyễn Huệ, Quận 1',
            'status' => 'active',
        ]);

        $seller2 = User::firstOrCreate(['email' => 'hanoiooh@admarket.vn'], [
            'role_id' => $sellerRole->id,
            'name' => 'Công ty Truyền thông Thủ Đô',
            'phone' => '0903000003',
            'password' => Hash::make('Seller@123'),
            'province' => 'Hà Nội',
            'district' => 'Hoàn Kiếm',
            'address' => '45 Tràng Tiền, Hoàn Kiếm',
            'status' => 'active',
        ]);

        SellerProfile::firstOrCreate(['user_id' => $seller1->id], [
            'company_name' => 'Công ty CP Quảng cáo Ngoài Trời Sài Gòn Media',
            'tax_code' => '0312345678',
            'representative_name' => 'Trần Minh Đối Tác',
            'phone' => '0902000002',
            'email' => 'seller@admarket.vn',
            'address' => '123 Nguyễn Huệ, Quận 1, TP. Hồ Chí Minh',
            'bank_name' => 'Vietcombank',
            'bank_account_number' => '0071000999888',
            'bank_account_name' => 'CONG TY CP QUANG CAO SAI GON MEDIA',
            'verification_status' => 'approved',
            'verified_at' => now(),
        ]);

        SellerProfile::firstOrCreate(['user_id' => $seller2->id], [
            'company_name' => 'Công ty TNHH Truyền thông Thủ Đô OOH',
            'tax_code' => '0108765432',
            'representative_name' => 'Lê Hoàng Nam',
            'phone' => '0903000003',
            'email' => 'hanoiooh@admarket.vn',
            'address' => '45 Tràng Tiền, Hoàn Kiếm, Hà Nội',
            'bank_name' => 'Techcombank',
            'bank_account_number' => '1903344556677',
            'bank_account_name' => 'CONG TY TNHH TRUYEN THONG THU DO OOH',
            'verification_status' => 'approved',
            'verified_at' => now(),
        ]);

        $customer = User::firstOrCreate(['email' => 'customer@admarket.vn'], [
            'role_id' => $customerRole->id,
            'name' => 'Lê Thị Khách Hàng',
            'phone' => '0909888777',
            'password' => Hash::make('Customer@123'),
            'province' => 'TP. Hồ Chí Minh',
            'district' => 'Quận 3',
            'address' => '88 Võ Văn Tần, Quận 3',
            'status' => 'active',
        ]);

        // 3. Categories (9 categories)
        $categoriesData = [
            ['name' => 'Billboard', 'icon' => 'monitor', 'description' => 'Biển quảng cáo tấm lớn một cột trên quốc lộ, cao tốc và cửa ngõ thành phố.'],
            ['name' => 'Pano quảng cáo', 'icon' => 'layout', 'description' => 'Pano ốp tường tại các ngã tư, vòng xoay có mật độ giao thông cao.'],
            ['name' => 'Billboard LED', 'icon' => 'tv', 'description' => 'Màn hình LED ngoài trời độ phân giải cao, phát TVC sống động ngày và đêm.'],
            ['name' => 'Quảng cáo trên tòa nhà', 'icon' => 'building-2', 'description' => 'Biển quảng cáo mặt tiền hoặc trên nóc các tòa nhà cao ốc, văn phòng.'],
            ['name' => 'Quảng cáo trên đường phố', 'icon' => 'signpost', 'description' => 'Hộp đèn dải phân cách, banner đường phố và biển chỉ dẫn đô thị.'],
            ['name' => 'Quảng cáo tại trung tâm thương mại', 'icon' => 'shopping-bag', 'description' => 'Màn hình LCD, banner thả trần, trụ quảng cáo tại TTTM sầm uất.'],
            ['name' => 'Quảng cáo tại nhà chờ xe buýt', 'icon' => 'bus', 'description' => 'Nhà chờ xe buýt có đèn chiếu sáng ban đêm, tiếp cận người đi đường tầm gần.'],
            ['name' => 'Quảng cáo tại sân bay', 'icon' => 'plane', 'description' => 'Vị trí quảng cáo cao cấp tại nhà ga quốc nội, quốc tế và khu vực lấy hành lý.'],
            ['name' => 'Quảng cáo tại các khu vực công cộng', 'icon' => 'map-pin', 'description' => 'Quảng trường, công viên, bến xe, ga tàu và khu vực phố đi bộ.'],
        ];

        $categoryMap = [];
        foreach ($categoriesData as $i => $cat) {
            $c = Category::firstOrCreate(['slug' => Str::slug($cat['name'])], [
                'name' => $cat['name'],
                'description' => $cat['description'],
                'icon' => $cat['icon'],
                'sort_order' => $i + 1,
                'is_active' => true,
            ]);
            $categoryMap[$cat['name']] = $c->id;
        }

        // 4. Real-coordinate Advertising Boards across Vietnam
        $boardsData = [
            [
                'seller_id' => $seller1->id, 'category' => 'Billboard LED',
                'name' => 'Màn hình LED Ngã 6 Phù Đổng - Quận 1',
                'code' => 'ADM-HCM-001', 'address' => 'Vòng xoay Ngã 6 Phù Đổng, Bến Thành',
                'province' => 'TP. Hồ Chí Minh', 'district' => 'Quận 1',
                'latitude' => 10.771990, 'longitude' => 106.693310,
                'width' => 12, 'height' => 8, 'direction' => 'Đông Nam', 'traffic_volume' => 185000,
                'lighting' => 'LED Full Color 10.000 nits', 'installation_position' => 'Mặt tiền tòa nhà góc vòng xoay',
                'base_price' => 120000000, 'price_unit' => 'month', 'minimum_rental_days' => 14,
                'status' => 'available', 'is_featured' => true, 'views_count' => 1540,
            ],
            [
                'seller_id' => $seller1->id, 'category' => 'Billboard',
                'name' => 'Billboard Trụ Độc Lập Cầu Sài Gòn - Hướng Thủ Đức',
                'code' => 'ADM-HCM-002', 'address' => 'Chân cầu Sài Gòn, Xa lộ Hà Nội, Thảo Điền',
                'province' => 'TP. Hồ Chí Minh', 'district' => 'TP. Thủ Đức',
                'latitude' => 10.800540, 'longitude' => 106.729150,
                'width' => 16, 'height' => 8, 'direction' => 'Tây Bắc', 'traffic_volume' => 240000,
                'lighting' => 'Đèn pha LED 16 bóng', 'installation_position' => 'Trụ thép 1 cột cao 18m',
                'base_price' => 95000000, 'price_unit' => 'month', 'minimum_rental_days' => 30,
                'status' => 'available', 'is_featured' => true, 'views_count' => 1280,
            ],
            [
                'seller_id' => $seller1->id, 'category' => 'Pano quảng cáo',
                'name' => 'Pano Ngã Tư Hàng Xanh - Bình Thạnh',
                'code' => 'ADM-HCM-003', 'address' => 'Ngã tư Hàng Xanh, Điện Biên Phủ',
                'province' => 'TP. Hồ Chí Minh', 'district' => 'Bình Thạnh',
                'latitude' => 10.801230, 'longitude' => 106.711480,
                'width' => 10, 'height' => 6, 'direction' => 'Nam', 'traffic_volume' => 160000,
                'lighting' => '8 đèn pha Metal Halide', 'installation_position' => 'Ốp hông tòa nhà góc ngã tư',
                'base_price' => 65000000, 'price_unit' => 'month', 'minimum_rental_days' => 30,
                'status' => 'booked', 'is_featured' => true, 'views_count' => 980,
            ],
            [
                'seller_id' => $seller1->id, 'category' => 'Quảng cáo tại sân bay',
                'name' => 'Hộp đèn LED Sảnh Ga Quốc Nội Tân Sơn Nhất',
                'code' => 'ADM-HCM-004', 'address' => 'Trường Sơn, Phường 2, Sân bay Tân Sơn Nhất',
                'province' => 'TP. Hồ Chí Minh', 'district' => 'Tân Bình',
                'latitude' => 10.818460, 'longitude' => 106.658820,
                'width' => 6, 'height' => 3, 'direction' => 'Trong nhà', 'traffic_volume' => 110000,
                'lighting' => 'Lightbox LED siêu sáng', 'installation_position' => 'Khu vực băng chuyền hành lý đến',
                'base_price' => 85000000, 'price_unit' => 'month', 'minimum_rental_days' => 30,
                'status' => 'available', 'is_featured' => true, 'views_count' => 860,
            ],
            [
                'seller_id' => $seller1->id, 'category' => 'Quảng cáo tại trung tâm thương mại',
                'name' => 'LED Thông Tầng Vincom Center Đồng Khởi',
                'code' => 'ADM-HCM-005', 'address' => '72 Lê Thánh Tôn, Bến Nghé',
                'province' => 'TP. Hồ Chí Minh', 'district' => 'Quận 1',
                'latitude' => 10.778150, 'longitude' => 106.701820,
                'width' => 5, 'height' => 9, 'direction' => 'Sảnh chính', 'traffic_volume' => 75000,
                'lighting' => 'LED P2.5 Indoor', 'installation_position' => 'Sảnh thông tầng B1-L3',
                'base_price' => 72000000, 'price_unit' => 'month', 'minimum_rental_days' => 14,
                'status' => 'available', 'is_featured' => false, 'views_count' => 740,
            ],
            [
                'seller_id' => $seller1->id, 'category' => 'Quảng cáo tại nhà chờ xe buýt',
                'name' => 'Nhà chờ xe buýt Phố đi bộ Nguyễn Huệ',
                'code' => 'ADM-HCM-006', 'address' => '68 Nguyễn Huệ, Bến Nghé',
                'province' => 'TP. Hồ Chí Minh', 'district' => 'Quận 1',
                'latitude' => 10.774520, 'longitude' => 106.703410,
                'width' => 2.4, 'height' => 1.5, 'direction' => 'Đông', 'traffic_volume' => 90000,
                'lighting' => 'Đèn LED hắt sáng 24/7', 'installation_position' => 'Trạm dừng tuyến 01, 19',
                'base_price' => 18000000, 'price_unit' => 'month', 'minimum_rental_days' => 15,
                'status' => 'available', 'is_featured' => false, 'views_count' => 510,
            ],
            [
                'seller_id' => $seller2->id, 'category' => 'Billboard LED',
                'name' => 'LED Quảng trường Đông Kinh Nghĩa Thục - Hồ Gươm',
                'code' => 'ADM-HN-001', 'address' => '7 Đinh Tiên Hoàng, Hàng Trống',
                'province' => 'Hà Nội', 'district' => 'Hoàn Kiếm',
                'latitude' => 21.031850, 'longitude' => 105.851590,
                'width' => 14, 'height' => 7, 'direction' => 'Tây Nam', 'traffic_volume' => 195000,
                'lighting' => 'LED Outdoor P6', 'installation_position' => 'Mặt tiền tòa nhà Hàm Cá Mập cũ',
                'base_price' => 145000000, 'price_unit' => 'month', 'minimum_rental_days' => 14,
                'status' => 'available', 'is_featured' => true, 'views_count' => 2100,
            ],
            [
                'seller_id' => $seller2->id, 'category' => 'Pano quảng cáo',
                'name' => 'Pano Ngã Tư Sở - Trường Chinh',
                'code' => 'ADM-HN-002', 'address' => 'Ngã tư Nguyễn Trãi - Tây Sơn - Trường Chinh',
                'province' => 'Hà Nội', 'district' => 'Thanh Xuân',
                'latitude' => 21.003680, 'longitude' => 105.820640,
                'width' => 12, 'height' => 7, 'direction' => 'Đông Bắc', 'traffic_volume' => 210000,
                'lighting' => '12 đèn pha LED 200W', 'installation_position' => 'Mặt tiền góc cầu vượt',
                'base_price' => 88000000, 'price_unit' => 'month', 'minimum_rental_days' => 30,
                'status' => 'available', 'is_featured' => true, 'views_count' => 1320,
            ],
            [
                'seller_id' => $seller2->id, 'category' => 'Quảng cáo trên tòa nhà',
                'name' => 'Biển Nóc Tòa Nhà Ngã Tư Thái Hà - Chùa Bộc',
                'code' => 'ADM-HN-003', 'address' => '2 Thái Hà, Trung Liệt',
                'province' => 'Hà Nội', 'district' => 'Đống Đa',
                'latitude' => 21.010210, 'longitude' => 105.823560,
                'width' => 15, 'height' => 6, 'direction' => 'Bắc', 'traffic_volume' => 130000,
                'lighting' => 'Đèn pha LED', 'installation_position' => 'Nóc tòa nhà 8 tầng',
                'base_price' => 75000000, 'price_unit' => 'month', 'minimum_rental_days' => 30,
                'status' => 'pending', 'is_featured' => false, 'views_count' => 640,
            ],
            [
                'seller_id' => $seller2->id, 'category' => 'Billboard',
                'name' => 'Billboard Cửa Ngõ Cao Tốc Pháp Vân - Cầu Giẽ',
                'code' => 'ADM-HN-004', 'address' => 'Km 182 Cao tốc Pháp Vân, Hoàng Liệt',
                'province' => 'Hà Nội', 'district' => 'Hoàng Mai',
                'latitude' => 20.958920, 'longitude' => 105.847350,
                'width' => 18, 'height' => 9, 'direction' => 'Nam', 'traffic_volume' => 175000,
                'lighting' => '16 đèn pha LED công suất lớn', 'installation_position' => 'Trụ thép 1 cột ven cao tốc',
                'base_price' => 79000000, 'price_unit' => 'month', 'minimum_rental_days' => 30,
                'status' => 'available', 'is_featured' => false, 'views_count' => 890,
            ],
            [
                'seller_id' => $seller1->id, 'category' => 'Billboard LED',
                'name' => 'Màn hình LED Đầu Cầu Rồng - Đường Bạch Đằng',
                'code' => 'ADM-DN-001', 'address' => 'Ngã tư Bạch Đằng - Nguyễn Văn Linh',
                'province' => 'Đà Nẵng', 'district' => 'Hải Châu',
                'latitude' => 16.061050, 'longitude' => 108.224490,
                'width' => 10, 'height' => 6, 'direction' => 'Đông', 'traffic_volume' => 125000,
                'lighting' => 'LED Outdoor P5', 'installation_position' => 'Góc quảng trường đầu Cầu Rồng',
                'base_price' => 68000000, 'price_unit' => 'month', 'minimum_rental_days' => 14,
                'status' => 'available', 'is_featured' => true, 'views_count' => 1120,
            ],
            [
                'seller_id' => $seller1->id, 'category' => 'Quảng cáo tại các khu vực công cộng',
                'name' => 'Cụm Hộp Đèn Công Viên Biển Đông',
                'code' => 'ADM-DN-002', 'address' => 'Võ Nguyên Giáp, Phước Mỹ',
                'province' => 'Đà Nẵng', 'district' => 'Sơn Trà',
                'latitude' => 16.068340, 'longitude' => 108.246450,
                'width' => 3, 'height' => 2, 'direction' => 'Biển Đông', 'traffic_volume' => 65000,
                'lighting' => 'LED hộp đèn 2 mặt', 'installation_position' => 'Lối đi bộ ven biển',
                'base_price' => 22000000, 'price_unit' => 'month', 'minimum_rental_days' => 15,
                'status' => 'available', 'is_featured' => false, 'views_count' => 420,
            ],
            [
                'seller_id' => $seller2->id, 'category' => 'Quảng cáo trên đường phố',
                'name' => 'Dải Hộp Đèn Đại Lộ Lê Hồng Phong',
                'code' => 'ADM-HP-001', 'address' => 'Ngã 5 Sân bay Cát Bi, Lê Hồng Phong',
                'province' => 'Hải Phòng', 'district' => 'Ngô Quyền',
                'latitude' => 20.840720, 'longitude' => 106.705840,
                'width' => 2.5, 'height' => 1.8, 'direction' => 'Đông Nam', 'traffic_volume' => 88000,
                'lighting' => 'LED xuyên sáng', 'installation_position' => 'Dải phân cách giữa đại lộ',
                'base_price' => 19500000, 'price_unit' => 'month', 'minimum_rental_days' => 30,
                'status' => 'available', 'is_featured' => false, 'views_count' => 380,
            ],
            [
                'seller_id' => $seller1->id, 'category' => 'Pano quảng cáo',
                'name' => 'Pano Bến Ninh Kiều - Đường Hai Bà Trưng',
                'code' => 'ADM-CT-001', 'address' => '52 Hai Bà Trưng, Tân An',
                'province' => 'Cần Thơ', 'district' => 'Ninh Kiều',
                'latitude' => 10.032990, 'longitude' => 105.787820,
                'width' => 9, 'height' => 5, 'direction' => 'Đông', 'traffic_volume' => 78000,
                'lighting' => '8 đèn pha LED', 'installation_position' => 'Mặt tiền góc công viên',
                'base_price' => 42000000, 'price_unit' => 'month', 'minimum_rental_days' => 30,
                'status' => 'available', 'is_featured' => false, 'views_count' => 460,
            ],
            [
                'seller_id' => $seller1->id, 'category' => 'Billboard',
                'name' => 'Billboard Quảng Trường 2/4 - Đường Trần Phú',
                'code' => 'ADM-KH-001', 'address' => '46 Trần Phú, Lộc Thọ',
                'province' => 'Khánh Hòa', 'district' => 'Nha Trang',
                'latitude' => 12.238790, 'longitude' => 109.196750,
                'width' => 12, 'height' => 6, 'direction' => 'Đông', 'traffic_volume' => 95000,
                'lighting' => '10 đèn pha LED', 'installation_position' => 'Khu vực trung tâm bãi biển',
                'base_price' => 55000000, 'price_unit' => 'month', 'minimum_rental_days' => 15,
                'status' => 'available', 'is_featured' => true, 'views_count' => 710,
            ],
        ];

        $createdBoards = [];
        foreach ($boardsData as $b) {
            $catId = $categoryMap[$b['category']];
            unset($b['category']);
            $b['category_id'] = $catId;
            $b['slug'] = Str::slug($b['name']);
            $b['area'] = round($b['width'] * $b['height'], 2);
            $b['approval_status'] = 'approved';
            $b['description'] = "Vị trí quảng cáo đắc địa tại {$b['address']}, {$b['district']}, {$b['province']}. Tầm nhìn thoáng rộng, không bị che khuất, lưu lượng giao thông ước tính {$b['traffic_volume']} lượt/ngày. Phù hợp cho chiến dịch nhận diện thương hiệu quy mô lớn.";

            $board = AdvertisingBoard::firstOrCreate(['code' => $b['code']], $b);
            $createdBoards[] = $board;

            if ($board->prices()->count() === 0) {
                $board->prices()->createMany([
                    ['name' => 'Gói 1 tháng tiêu chuẩn', 'duration_days' => 30, 'price' => $board->base_price, 'discount_percent' => 0],
                    ['name' => 'Gói 3 tháng (Ưu đãi 5%)', 'duration_days' => 90, 'price' => round($board->base_price * 3 * 0.95), 'discount_percent' => 5],
                    ['name' => 'Gói 6 tháng (Ưu đãi 10%)', 'duration_days' => 180, 'price' => round($board->base_price * 6 * 0.90), 'discount_percent' => 10],
                ]);
            }
        }

        // 5. Sample Order + Review
        if (Order::count() === 0 && count($createdBoards) > 2) {
            $sampleBoard = $createdBoards[2];
            $order = Order::create([
                'order_code' => 'ADM-20261201-DEMO1',
                'user_id' => $customer->id,
                'customer_name' => $customer->name,
                'customer_email' => $customer->email,
                'customer_phone' => $customer->phone,
                'customer_company' => 'Công ty TNHH Thương Mại Minh Anh',
                'customer_address' => $customer->address,
                'subtotal' => 65000000,
                'service_fee' => 3250000,
                'discount_amount' => 0,
                'total_amount' => 68250000,
                'payment_method' => 'bank_transfer',
                'payment_status' => 'paid',
                'order_status' => 'completed',
                'confirmed_at' => now()->subDays(35),
            ]);

            OrderItem::create([
                'order_id' => $order->id,
                'board_id' => $sampleBoard->id,
                'seller_id' => $sampleBoard->seller_id,
                'board_name' => $sampleBoard->name,
                'board_code' => $sampleBoard->code,
                'start_date' => now()->subDays(32)->toDateString(),
                'end_date' => now()->subDays(2)->toDateString(),
                'rental_days' => 30,
                'unit_price' => round(65000000 / 30),
                'subtotal' => 65000000,
                'commission_rate' => 10,
                'commission_amount' => 6500000,
                'seller_earning' => 58500000,
                'item_status' => 'completed',
            ]);

            Review::create([
                'board_id' => $sampleBoard->id,
                'user_id' => $customer->id,
                'order_id' => $order->id,
                'rating' => 5,
                'comment' => 'Vị trí ngã tư cực kỳ đông đúc, ánh sáng ban đêm rõ nét. Quy trình đặt thuê trên ADMARKET nhanh chóng và minh bạch.',
                'is_approved' => true,
            ]);

            AdvertisingAvailability::create([
                'board_id' => $sampleBoard->id,
                'start_date' => now()->toDateString(),
                'end_date' => now()->addDays(25)->toDateString(),
                'status' => 'booked',
                'order_id' => $order->id,
                'note' => 'Chiến dịch Tết 2027',
            ]);
        }

        // 6. Coupons
        Coupon::firstOrCreate(['code' => 'ADMARKET10'], [
            'name' => 'Giảm 10% cho chiến dịch đầu tiên',
            'type' => 'percent',
            'value' => 10,
            'min_order_amount' => 10000000,
            'max_discount_amount' => 15000000,
            'usage_limit' => 100,
            'expires_at' => now()->addMonths(6),
            'is_active' => true,
        ]);

        Coupon::firstOrCreate(['code' => 'OOH5TR'], [
            'name' => 'Giảm trực tiếp 5.000.000đ',
            'type' => 'fixed',
            'value' => 5000000,
            'min_order_amount' => 50000000,
            'usage_limit' => 50,
            'expires_at' => now()->addMonths(3),
            'is_active' => true,
        ]);

        // 7. News Posts
        $postCat1 = PostCategory::firstOrCreate(['slug' => 'kien-thuc-ooh'], ['name' => 'Kiến thức OOH']);
        $postCat2 = PostCategory::firstOrCreate(['slug' => 'xu-huong-quang-cao'], ['name' => 'Xu hướng quảng cáo']);

        $posts = [
            [
                'post_category_id' => $postCat1->id,
                'title' => 'Hướng dẫn chọn vị trí Billboard ngoài trời đạt ROI cao nhất',
                'excerpt' => 'Những tiêu chí vàng về tầm nhìn, lưu lượng giao thông và góc chiếu sáng khi thuê biển quảng cáo ngoài trời.',
                'content' => "<p>Quảng cáo ngoài trời (OOH) vẫn là kênh xây dựng độ phủ thương hiệu mạnh mẽ nhất tại các đô thị lớn. Để tối ưu chi phí, doanh nghiệp cần đánh giá 4 yếu tố cốt lõi: vị trí nút giao thông, tầm nhìn không vật cản tối thiểu 100m, hướng di chuyển của dòng xe và hệ thống chiếu sáng ban đêm.</p><p>Với bản đồ số tại ADMARKET, bạn có thể kiểm tra trực quan bán kính tiếp cận, lưu lượng phương tiện ước tính và so sánh giá thuê theo ngày/tháng minh bạch.</p>",
                'is_featured' => true,
            ],
            [
                'post_category_id' => $postCat2->id,
                'title' => 'Xu hướng DOOH - Màn hình LED ngoài trời bùng nổ năm 2026',
                'excerpt' => 'Màn hình LED kỹ thuật số ngoài trời cho phép phát sóng nội dung linh hoạt theo khung giờ vàng.',
                'content' => "<p>Digital Out-of-Home (DOOH) đang thay đổi cách các nhãn hàng tương tác với người tiêu dùng đô thị. Không cần chi phí in bạt và thi công thay thế, màn hình LED cho phép cập nhật TVC theo thời gian thực.</p>",
                'is_featured' => true,
            ],
            [
                'post_category_id' => $postCat1->id,
                'title' => 'Quy trình xin cấp phép và triển khai chiến dịch Pano nội đô',
                'excerpt' => 'Tổng hợp các lưu ý pháp lý và kỹ thuật cần biết trước khi khởi chạy chiến dịch quảng cáo tấm lớn.',
                'content' => "<p>Mọi biển quảng cáo trên hệ thống ADMARKET đều được kiểm duyệt hồ sơ pháp lý và tọa độ thực tế trước khi hiển thị công khai, giúp nhãn hàng an tâm triển khai chiến dịch đúng tiến độ.</p>",
                'is_featured' => false,
            ],
        ];

        foreach ($posts as $p) {
            Post::firstOrCreate(['slug' => Str::slug($p['title'])], [
                ...$p,
                'author_id' => $admin->id,
                'status' => 'published',
                'published_at' => now(),
            ]);
        }

        // 8. Settings
        $defaults = [
            'site_name' => 'ADMARKET',
            'site_tagline' => 'Sàn giao dịch biển quảng cáo ngoài trời hàng đầu Việt Nam',
            'hotline' => '1900 6868',
            'support_email' => 'support@admarket.vn',
            'company_address' => 'Tầng 12, Tòa nhà Viettel Complex, 285 Cách Mạng Tháng 8, Quận 10, TP. Hồ Chí Minh',
            'bank_name' => 'Ngân hàng TMCP Ngoại Thương Việt Nam (Vietcombank)',
            'bank_account_number' => '1029384756',
            'bank_account_name' => 'CONG TY CO PHAN ADMARKET VIET NAM',
            'service_fee_percent' => '5',
            'commission_rate' => '10',
            'order_hold_minutes' => '30',
        ];
        foreach ($defaults as $k => $v) {
            Setting::setValue($k, $v);
        }
    }
}
