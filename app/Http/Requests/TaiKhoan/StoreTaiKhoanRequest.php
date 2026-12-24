<?php

namespace App\Http\Requests\TaiKhoan;

use Illuminate\Foundation\Http\FormRequest;

class StoreTaiKhoanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('tai_khoan.create') ?? false;
    }

    public function rules(): array
    {
        $canAssignRole = $this->user()?->hasPermission('tai_khoan.assign_role') ?? false;

        return [
            'ho_ten' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:tai_khoans,email',
            'mat_khau' => 'required|string|min:6|confirmed',
            'so_dien_thoai' => 'nullable|string|max:20',
            'dia_chi' => 'nullable|string|max:255',
            'vai_tro_ids' => $canAssignRole ? 'required|array|min:1' : 'nullable|array',
            'vai_tro_ids.*' => 'integer|exists:vai_tros,id',
            'trang_thai' => 'nullable|string|in:hoat_dong,khoa',
        ];
    }

    public function messages(): array
    {
        return [
            'ho_ten.required' => 'Vui lòng nhập họ và tên.',
            'ho_ten.max' => 'Họ và tên không được vượt quá 100 ký tự.',
            'email.required' => 'Vui lòng nhập địa chỉ email.',
            'email.email' => 'Địa chỉ email không đúng định dạng.',
            'email.max' => 'Địa chỉ email không được vượt quá 150 ký tự.',
            'email.unique' => 'Email này đã được sử dụng bởi tài khoản khác.',
            'mat_khau.required' => 'Vui lòng nhập mật khẩu.',
            'mat_khau.min' => 'Mật khẩu phải có ít nhất 6 ký tự.',
            'mat_khau.confirmed' => 'Xác nhận mật khẩu không khớp.',
            'vai_tro_ids.required' => 'Vui lòng chọn ít nhất một vai trò cho tài khoản.',
            'vai_tro_ids.min' => 'Vui lòng chọn ít nhất một vai trò cho tài khoản.',
            'vai_tro_ids.array' => 'Danh sách vai trò không hợp lệ.',
            'vai_tro_ids.*.exists' => 'Một hoặc nhiều vai trò được chọn không tồn tại.',
            'trang_thai.in' => 'Trạng thái tài khoản không hợp lệ.',
        ];
    }
}
