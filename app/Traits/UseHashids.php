<?php

namespace App\Traits;

use Vinkla\Hashids\Facades\Hashids;

trait UseHashids
{
    /**
     * 1. MANIPULASI OUTPUT:
     * Ubah ID asli menjadi Hash saat data diubah menjadi JSON (dikirim ke Frontend)
     *
     * @return array
     */
    public function toArray()
    {
        $array = parent::toArray();
        
        if (isset($array['id'])) {
            $array['id'] = Hashids::encode($array['id']);
        }
        
        return $array;
    }

    /**
     * 2. MANIPULASI INPUT (Route Model Binding):
     * Terjemahkan Hash dari URL Frontend kembali menjadi angka ID asli sebelum query ke Database
     *
     * @param  mixed  $value
     * @param  string|null  $field
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function resolveRouteBinding($value, $field = null)
    {
        $decoded = Hashids::decode($value);
        $id = $decoded[0] ?? null;

        // TRIK UNTUK INTELEPHENSE: 
        // Deklarasikan tipe data secara eksplisit pada variabel lokal
        /** @var \Illuminate\Database\Eloquent\Model $model */
        $model = $this;

        // Sekarang Intelephense akan mengenali method 'where' dan 'getRouteKeyName'
        return $model->where($field ?? $model->getRouteKeyName(), $id)->firstOrFail();
    }
}