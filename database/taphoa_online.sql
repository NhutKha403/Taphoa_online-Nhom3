
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE TABLE `chi_tiet_hoa_don` (
  `IdCTHD` int(11) NOT NULL,
  `IdHD` int(11) NOT NULL,
  `IdSP` int(11) NOT NULL,
  `SoLuong` int(11) NOT NULL,
  `Gia` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

CREATE TABLE `hoa_don` (
  `IdHD` int(11) NOT NULL,
  `NgayLap` datetime NOT NULL,
  `HoTen` varchar(255) NOT NULL,
  `DiaChi` text NOT NULL,
  `SĐT` varchar(12) NOT NULL,
  `TongTien` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

CREATE TABLE `loai_san_pham` (
  `MaLoai` int(11) NOT NULL,
  `TenLoai` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

INSERT INTO `loai_san_pham` (`MaLoai`, `TenLoai`) VALUES
(1, 'Rau củ quả tươi'),
(2, 'Đồ uống, Giải khát'),
(3, 'Mì gói, Bún miến'),
(4, 'Gia vị, Dầu ăn'),
(5, 'Hóa mỹ phẩm '),
(6, 'Thực phẩm tươi sống');

CREATE TABLE `san_pham` (
  `IdSP` int(11) NOT NULL,
  `TenSP` varchar(255) NOT NULL,
  `MaLoai` int(11) NOT NULL,
  `HinhAnh` varchar(100) NOT NULL,
  `Gia` float NOT NULL,
  `ThongTinSP` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

INSERT INTO `san_pham` (`IdSP`, `TenSP`, `MaLoai`, `HinhAnh`, `Gia`, `ThongTinSP`) VALUES
(1, 'Bắp cải tím (1 bắp/1kg)', 1, 'bap-cai-tim.webp', 35000, 'Bắp tím, giòn, ngọt, tươi, to.'),
(2, 'Bắp cải trắng (1 bắp/1kg)', 1, 'bap-cai-trang.jpg', 25000, 'Bắp xanh, giòn, ngọt, tươi, to.'),
(3, 'Cà chua (1 khay/300g)', 1, 'ca-chua.jpg', 26000, ' Vỏ đỏ, tươi, mềm, chua ngọt nhẹ, thơm.'),
(4, 'Cà rốt (300g)', 1, 'ca-rot.webp', 12000, 'Cam, tươi, cứng, giòn, sạch.'),
(5, 'Hành lá (1 bó/100g)\r\n', 1, 'hanh-la.jpg', 8000, 'Hành lá là gia vị chủ yếu trong các món canh bởi vị thơm đặc trưng của nó. Người xưa đã có câu trăm thứ canh không có hành là không ngon, bởi vậy hành lá là nguyên liệu được sử dụng rộng rãi trong hầu hết các bữa ăn gia đình.'),
(6, 'Rau diếp cá (1 bó/300g)', 1, 'diep-ca.jpg', 21000, 'Rau diếp cá là loại rau gia vị và dược liệu thân thảo sống lâu năm, ưa ẩm, rất phổ biến ở Việt Nam.'),
(7, 'Dưa leo (1 khay/400g)', 1, 'dua-leo.jpg', 17000, '- Tươi ngon, giòn, chắc quả\r\n- Được trồng bằng công nghệ cao đảm bảo an toàn và chất lượng\r\n- Không chứa dư lượng thuốc BVTV hoá học'),
(8, 'Nước suối AQUAFINA (1 chai)', 2, 'nuoc-suoi.jpg', 6000, 'Là nước tinh khiết (khác với nước khoáng), không màu, không mùi, không chứa khoáng chất hay ga, mang lại vị thanh mát, dễ uống.'),
(9, 'Coca-Cola (1 lon)', 2, 'coca.jpg', 10000, 'Vị ngọt đậm, có ga sảng khoái kèm hậu vị hơi cay nhẹ và chua thanh đặc trưng từ chiết xuất thực vật tự nhiên và caffeine.'),
(10, 'C2 (1 chai)', 2, 'c2.webp', 10000, 'Vị trà thanh mát, chát nhẹ đặc trưng hòa quyện cùng vị ngọt dịu và hương trái cây tươi mát.'),
(11, '0 Độ (1 chai)', 2, 'odo.png', 10000, 'Vị trà xanh chát nhẹ hài hòa cùng vị ngọt thanh và hương chanh tươi mát, dễ uống, không gây cảm giác gắt cổ.'),
(12, 'Pepsi (1 lon)', 2, 'pepsi.webp', 10000, 'Vị ngọt đậm, nhiều ga sảng khoái kèm hương cam chanh (citrus) nhẹ nhàng tạo cảm giác tươi mát và êm dịu hơn so với vị cay nhẹ của Coca-Cola.'),
(13, 'Sting (1 chai)', 2, 'sting.webp', 10000, 'Vị ngọt đậm, có ga sảng khoái hòa quyện cùng hương dâu tây thơm nồng.'),
(14, 'Mì hảo hảo (1 gói)', 3, 'mi-hao-hao.jpg', 4000, 'Sợi mì vàng dai ngon đặc trưng kết hợp cùng nước súp đậm đà, chua cay hài hòa.'),
(15, 'Cháo Yến dinh dưỡng (1 gói)', 3, 'chao.webp', 10000, 'Hạt cháo mềm mịn, nở đều, hòa quyện cùng nước dùng thanh ngọt tự nhiên từ thịt, nấm và tổ yến, rất dễ ăn và nhẹ bụng.'),
(16, 'Bún Vinh Thạnh (1 gói)', 3, 'bun-kho.jpg', 18000, 'Sợi bún khô màu trắng tự nhiên, nhỏ và dai, khi trụng hoặc xào giữ được độ mềm mà không bị bở nát.'),
(17, 'Miến Phú Hương (1 gói)', 3, 'mien.jpg', 25300, 'Làm từ tinh bột khoai tây, tinh bột đậu hà lan kết hợp tinh bột đậu xanh, giúp sợi miến trong, dai trơn và không bị bở nát khi chế nước sôi.'),
(18, 'Phở gói Đệ Nhất (1 gói)', 3, 'pho-goi.jpg', 10800, 'Sợi phở gạo mềm dai tự nhiên kết hợp cùng gói nước cốt hầm từ xương và thịt trong 12 giờ, thơm nồng mùi gừng, quế, hồi và hành lá sấy.'),
(19, 'Mì SiuKsay (1 gói)', 3, 'mi-siukay.webp', 14000, 'Vắt mì lớn 128g (gần gấp đôi mì gói thường) với sợi mì to, dày và dai ngon; đi kèm gói ớt riêng để người ăn tự điều chỉnh độ cay.'),
(20, 'Nước mắm Nam Ngư', 4, 'nuoc-mam-nam-ngu.webp', 54000, 'Chiết xuất từ tinh cốt cá cơm kết hợp công nghệ thanh trùng khép kín giúp giữ màu cánh gián trong đẹp mắt và hạn chế mùi nồng gắt.   '),
(21, 'Ajinomoto Bột Ngọt', 4, 'bot-ngot.jpg', 34500, 'Lên men tự nhiên từ mật mía đường và tinh bột khoai mì (sắn), chứa trên 99% Monosodium Glutamate (MSG) tinh khiết.'),
(22, 'Dầu thực vật Tường An Cooking Oil (chai 400ml)', 4, 'dau-an.jpg', 25000, 'Sắc dầu vàng trong, không cholesterol và chịu nhiệt tốt cho mọi món chiên, xào.   '),
(23, 'Đường Biên Hòa', 4, 'duong.webp', 29800, 'Hạt trắng mịn, không dùng hóa chất tẩy trắng.'),
(24, 'Hạt Nêm Knorr Thịt Thăn Xương Ống (1 gói/400g)', 4, 'hat-nem.webp', 30500, 'Chiết xuất từ thịt thăn, xương ống và tủy kết hợp muối, đường, bột sắn giúp nước canh trong và ngọt đậm.'),
(25, 'Nước tương Tam Thái Tư', 4, 'nuoc-tuong.jpg', 20500, 'Dòng tiêu chuẩn với vị thanh dịu, thơm mùi đậu nành, hợp dùng để chấm trực tiếp (rau luộc, đậu hũ, đồ chiên) hoặc nêm nếm.'),
(26, 'Nước Giặt Omo Matic (1 túi/2,2kg)', 5, 'omo.webp', 115000, 'Dùng công nghệ màng chắn Polyshield giúp đánh bật vết bẩn nhanh trong máy giặt cửa trên mà không cần ngâm lâu.'),
(27, 'Comfort Nước Xả Vải Giữ Màu 1 Lần Xả Hương Ban Mai (1 túi/3,7L)', 5, 'comfort.webp', 282000, 'Giúp làm mềm sợi vải, giữ màu quần áo và lưu hương tươi mát ngay cả khi phơi trong nhà.'),
(28, 'Nước rửa chén Sunlight Chanh (750g)\r\n', 5, 'sunlight.webp', 28000, 'Dùng thành phần làm sạch gốc thực vật, giúp đánh bay dầu mỡ và khử mùi tanh nhanh nhưng vẫn dịu nhẹ cho da tay.'),
(29, 'Dầu Gội 9 Thảo Dược Cổ Truyền Sạch Gàu & Giảm Rụng Clear (630g)\r\n', 5, 'clear.webp', 167000, 'Kết hợp các chiết xuất thảo mộc giúp làm sạch gàu từ gốc, ngăn gàu quay lại và giảm gãy rụng tóc.'),
(30, 'Sữa Tắm Lifebuoy Than Hoạt Tính Cám Gạo \r\n(800g)', 5, 'lifebuoy.webp', 152000, 'Chứa than hoạt tính giúp làm sạch sâu bụi mịn PM2.5, vi khuẩn và hỗ trợ giảm mùi cơ thể hiệu quả.'),
(31, 'Kem Đánh Răng P/S Chăm Sóc Toàn Diện \r\n(1 tép/230g)\r\n', 5, 'ps.webp', 41000, 'Bổ sung khoáng chất Flour và hạt canxi siêu nhỏ giúp ngừa sâu răng, làm sạch mảng bám cùng hương bạc hà mát dịu.'),
(32, 'Ba rọi heo (500g)', 6, 'ba-roi.webp', 88900, 'Có tỷ lệ nạc và mỡ xen kẽ đều, giúp thịt mềm béo mà không khô khi kho, luộc hoặc nướng.'),
(33, 'Phi lê Ức Gà Có da (500g)\r\n', 6, 'ga.webp', 52000, 'Giàu đạm và ít béo, có thớ thịt mềm mịn, dễ chế biến các món áp chảo, xào rau củ hoặc luộc xé phay.'),
(34, 'Thịt Bò Bít Tết Fuji Foods (1 gói/200g)', 6, 'bo.jpg', 195000, 'Cắt sẵn từng miếng vừa ăn, cho độ mềm ngọt đặc trưng khi áp chảo hoặc nướng nhanh tại nhà.'),
(35, 'Trứng gà (1 vỉ/10 trứng)', 6, 'trung.jpg', 26500, 'Đóng vỉ sạch sẽ với kích thước trứng đồng đều, tiện dùng chiên, luộc hoặc làm bánh hằng ngày.'),
(36, 'Cá hồi Nauy tươi - Phi lê đuôi\r\n', 6, 'ca-hoi.jpg', 520000, 'Giàu Omega-3 và thịt chắc ít mỡ, phù hợp để áp chảo, nướng giấy bạc hoặc nấu cháo dinh dưỡng.'),
(37, 'CÁ MAI PHI LÊ (1 vỉ/500g)', 6, 'ca-mai.jpg', 139000, 'Đã được làm sạch và lóc xương sẵn, giữ vị thịt trắng ngọt để làm gỏi cá, chiên giòn hoặc kho rim.');


ALTER TABLE `chi_tiet_hoa_don`
  ADD PRIMARY KEY (`IdCTHD`),
  ADD KEY `IdHD` (`IdHD`),
  ADD KEY `IdSP` (`IdSP`);

ALTER TABLE `hoa_don`
  ADD PRIMARY KEY (`IdHD`);

ALTER TABLE `loai_san_pham`
  ADD PRIMARY KEY (`MaLoai`);

ALTER TABLE `san_pham`
  ADD PRIMARY KEY (`IdSP`),
  ADD KEY `MaLoai` (`MaLoai`);

ALTER TABLE `chi_tiet_hoa_don`
  MODIFY `IdCTHD` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `hoa_don`
  MODIFY `IdHD` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `loai_san_pham`
  MODIFY `MaLoai` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

ALTER TABLE `san_pham`
  MODIFY `IdSP` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

ALTER TABLE `chi_tiet_hoa_don`
  ADD CONSTRAINT `chi_tiet_hoa_don_ibfk_1` FOREIGN KEY (`IdHD`) REFERENCES `hoa_don` (`IdHD`),
  ADD CONSTRAINT `chi_tiet_hoa_don_ibfk_2` FOREIGN KEY (`IdSP`) REFERENCES `san_pham` (`IdSP`);

ALTER TABLE `san_pham`
  ADD CONSTRAINT `san_pham_ibfk_1` FOREIGN KEY (`MaLoai`) REFERENCES `loai_san_pham` (`MaLoai`);
COMMIT;
