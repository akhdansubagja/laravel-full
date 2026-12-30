<?php

namespace App\Http\Requests;

use App\Models\Asset;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AssetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'asset_code' => strtoupper(trim((string) $this->input('asset_code', ''))),
            'name' => trim((string) $this->input('name', '')),
            'brand' => trim((string) $this->input('brand', '')),
            'serial_number' => trim((string) $this->input('serial_number', '')),
            'location' => trim((string) $this->input('location', '')),
            'pic_name' => trim((string) $this->input('pic_name', '')),
            'unit_price' => Asset::normalizePrice($this->input('unit_price', '0')),
            'purchase_date' => trim((string) $this->input('purchase_date', '')) ?: null,
            'notes' => trim((string) $this->input('notes', '')),
        ]);
    }

    public function rules(): array
    {
        $asset = $this->route('asset');
        $assetId = $asset instanceof Asset ? $asset->id : (is_numeric($asset) ? (int) $asset : null);

        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'asset_code' => [
                'required',
                'string',
                'max:50',
                'regex:/^[A-Z0-9\-_\/]+$/',
                Rule::unique('assets', 'asset_code')->ignore($assetId),
            ],
            'name' => ['required', 'string', 'max:150'],
            'brand' => ['nullable', 'string', 'max:100'],
            'serial_number' => ['nullable', 'string', 'max:100'],
            'location' => ['nullable', 'string', 'max:120'],
            'pic_name' => ['nullable', 'string', 'max:100'],
            'quantity' => ['required', 'integer', 'min:1', 'max:1000000'],
            'unit_price' => ['required', 'numeric', 'min:0'],
            'purchase_date' => ['nullable', 'date_format:Y-m-d'],
            'status' => ['required', Rule::in(array_keys(Asset::STATUSES))],
            'notes' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak ditemukan.',
            'asset_code.required' => 'Kode aset wajib diisi.',
            'asset_code.regex' => 'Kode aset hanya boleh berisi huruf, angka, -, _, atau /.',
            'asset_code.unique' => 'Kode aset sudah digunakan.',
            'name.required' => 'Nama aset wajib diisi.',
            'quantity.required' => 'Jumlah unit wajib diisi.',
            'quantity.integer' => 'Jumlah unit harus berupa bilangan bulat.',
            'quantity.min' => 'Jumlah unit minimal 1.',
            'unit_price.numeric' => 'Harga satuan harus berupa angka valid.',
            'unit_price.min' => 'Harga satuan tidak boleh negatif.',
            'purchase_date.date_format' => 'Format tanggal beli harus YYYY-MM-DD.',
            'status.in' => 'Status aset tidak valid.',
        ];
    }
}
