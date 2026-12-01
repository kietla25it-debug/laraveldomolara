@extends('admin_layout')
@section('admin_content')
<div class="table-agile-info">
    <div class="panel panel-default">
        <div class="panel-heading">
            Liệt kê sản phẩm
        </div>
        <div class="table-responsive">
            <table class="table table-striped b-t b-light">
                <thead>
                    <tr>
                        <th>Tên sản phẩm</th>
                        <th>Giá</th>
                        <th>Hình ảnh</th>
                        <th>Danh mục</th>
                        <th>Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($all_product as $key => $pro)
                    <tr>
                        <td>{{ $pro->product_name }}</td>
                        <td>{{ number_format($pro->product_price) }} VNĐ</td>
                        <td>
                            <img src="{{ asset('public/uploads/product/'.$pro->product_image) }}" height="80" width="80" style="object-fit: cover;">
                        </td>
                        <td>{{ $pro->category_name }}</td>
                        <td>{{ $pro->product_status == 1 ? 'Hiển thị' : 'Ẩn' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection