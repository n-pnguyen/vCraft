<?php

namespace App\Http\Requests\Admin;

// Sửa tin tức: cùng quy tắc với tạo; để trống ảnh bìa thì giữ ảnh cũ
class UpdateNewsRequest extends StoreNewsRequest {}
