<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

class Producto extends Model
{
    use HasFactory;

    protected $fillable = [
        'codigo',
        'nombre',
        'descripcion',
        'categoria_id',
        'marca_id',
        'presentacion_id',
        'img_path',
        'estado',
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    public function marca()
    {
        return $this->belongsTo(Marca::class);
    }

    public function presentacion()
    {
        return $this->belongsTo(Presentacion::class);
    }

    public function stocks()
    {
        return $this->hasMany(Stock::class, 'producto_id'); 
    }

    public function detalleCompras()
    {
        return $this->hasMany(DetalleCompra::class);
    }

    public function detalleVentas()
    {
        return $this->hasMany(DetalleVenta::class);
    }

    public function detalleProformas()
    {
        return $this->hasMany(DetalleProforma::class);
    }

    public function handleUploadImage(UploadedFile $file)
    {
        $filename = time() . '_' . $file->getClientOriginalName();
        $path = $file->storeAs('productos', $filename, 'public');

        return $path;
    }
}