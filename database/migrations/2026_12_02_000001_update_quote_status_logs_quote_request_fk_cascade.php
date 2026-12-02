<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Đổi FK quote_status_logs.quote_request_id sang xóa theo (docs/03 mục 7.3, nhật ký nhóm):
// xóa yêu cầu nháp (đã có log null→draft) không còn lỗi FK. Không sửa migration 000015.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quote_status_logs', function (Blueprint $table) {
            $table->dropForeign(['quote_request_id']);
            $table->foreign('quote_request_id')
                ->references('id')->on('quote_requests')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        // Trả về như cũ: chặn xóa bản ghi cha
        Schema::table('quote_status_logs', function (Blueprint $table) {
            $table->dropForeign(['quote_request_id']);
            $table->foreign('quote_request_id')
                ->references('id')->on('quote_requests');
        });
    }
};
