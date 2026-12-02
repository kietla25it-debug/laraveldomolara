@extends('admin_layout')
@section('admin_content')
<div class="table-agile-info">
    <div class="panel panel-default">
        <div class="panel-heading">
            Liệt kê sản phẩm
        </div>
        <div class="table-responsive">
            <?php
                $message = Session::get('message');
                if ($message) {
                    echo '<span class="text-alert">' . $message . '</span>';
                    Session::put('message', null);
                }
            ?>
            <table class="table table-striped b-t b-light">
                <thead>
                    <tr>
                        <th>Tên sản phẩm</th>
                        <th>Slug</th>
                        <th>Giá</th>
                        <th>Hình ảnh</th>
                        <th>Danh mục</th>
                        <th>Thương hiệu</th>
                        <th>Hiển thị</th>
                        <th style="width:60px;"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($all_product as $key => $pro)
                    <tr>
                        <td>{{ $pro->product_name }}</td>
                        <td>{{ $pro->product_slug }}</td>
                        <td>{{ number_format((float)$pro->product_price) }} VNĐ</td>
                        <td>
                            <img src="{{ asset('public/uploads/product/'.$pro->product_image) }}" height="80" width="80" style="object-fit: cover;">
                        </td>
                        <td>{{ $pro->category_name }}</td>
                        <td>{{ $pro->brand_name }}</td>
                        <td>
                            <span class="text-ellipsis">
                                @if($pro->product_status == 1)
                                    <a href="{{ URL::to('/unactive-product/'.$pro->product_id) }}">
                                        <span class="fa-thumb-styling fa fa-thumbs-up" style="font-size: 22px; color: green;"></span>
                                    </a>
                                @else
                                    <a href="{{ URL::to('/active-product/'.$pro->product_id) }}">
                                        <span class="fa-thumb-styling fa fa-thumbs-down" style="font-size: 22px; color: red;"></span>
                                    </a>
                                @endif
                            </span>
                        </td>
                        <td>
                            <a href="{{ URL::to('/edit-product/'.$pro->product_id) }}" class="active styling-edit">
                                <i class="fa fa-pencil-square-o text-success text-active"></i>
                            </a>
                            <a onclick="return confirm('Bạn có chắc là muốn xóa sản phẩm này không?')" href="{{ URL::to('/delete-product/'.$pro->product_id) }}" class="active styling-edit">
                                <i class="fa fa-times text-danger text"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection