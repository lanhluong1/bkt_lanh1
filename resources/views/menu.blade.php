<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý sản phẩm & danh mục</title>
    <style>
        body { font-family: Arial; padding:20px; }
        button { margin: 5px; padding: 10px 20px; }
        .item { border:1px solid #ccc; padding:10px; margin:5px; }
    </style>
</head>
<body>
    <h1>Quản lý sản phẩm & danh mục</h1>
        <a href="/sanpham"><button>Sản phẩm</button></a>
        <a href="/danhmuc"><button>Danh mục</button></a>
        <a href="/sanpham/create"><button>Thêm sản phẩm</button></a>
        <a href="/danhmuc/create"><button>Thêm danh mục</button></a>
    <hr>
    @if(isset($sanpham))
        <h2>Danh sách sản phẩm</h2>
        @foreach($sanpham as $sp)
            <div class="item">
                <strong>{{ $sp->TenSP }}</strong>
                Số lượng Còn: {{ $sp->SoLuong }}
                Giá: {{ number_format($sp->GiaSP) }} đ
                <a href="/sanpham/delete/{{ $sp->MaSP }}"><button>Xóa</button></a>
                <a href="/sanpham/edit/{{ $sp->MaSP }}"><button>Sửa</button></a>
            </div>
        @endforeach
    @endif
    @if(!empty($sua) && $sua === true)
    <h2>Sửa sản phẩm</h2>
    <form action="/sanpham/update/" method="POST">
        @csrf
        <input type="text" name="TenSP" required>
        <input type="number" name="SoLuong"  min="0" required>
        <input type="number" name="GiaSP"  min="0" required>
        <button type="submit">Cập nhật</button>
    </form>
    @endif
    @if(isset($danhmuc))git remote add origin https://github.com/lanhluong1/BKT_LuongVanLanh.git
git branch -M main
git push -u origin main
        <h2>Danh sách danh mục</h2>
        @foreach($danhmuc as $dm)
            <div class="item">
                <strong>{{ $dm->NoiDung }}</strong>
                <a href="/danhmuc/delete/{{ $dm->MaDM }}"><button>Xóa</button></a>
            </div>
        @endforeach
    @endif
    @if(!empty($them) && $them === true)
    <h2>Thêm sản phẩm mới</h2>
    <form action="/sanpham/store" method="POST">
        @csrf
        <input type="text" name="TenSP" placeholder="Tên sản phẩm" required>
        <input type="number" name="SoLuong" placeholder="Số lượng" min="0" required>
        <input type="number" name="GiaSP" placeholder="Giá" min="0" required>
        <button type="submit">Thêm</button>
    </form>
    @endif
    @if(!empty($themDM) && $themDM === true)
    <h2>Thêm sản phẩm mới</h2>
    <form action="/danhmuc/store" method="POST">
        @csrf
        <input type="text" name="NoiDung" placeholder="Nội dung" required>
        <button type="submit">Thêm</button>
    </form>
    @endif
</body>
</html>