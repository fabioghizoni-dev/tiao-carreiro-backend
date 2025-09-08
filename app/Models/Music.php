<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Music extends Model
{
    use HasFactory;

    protected $table = 'musics';

    protected $fillable = [
        'titulo',
        'visualizacoes',
        'youtube_id',
        'thumb',
        'approved'
    ];

    protected $casts = [
        'visualizacoes' => 'integer',
        'approved' => 'boolean',
    ];

    /**
     * Scope para músicas aprovadas
     */
    public function scopeApproved($query)
    {
        return $query->where('approved', true);
    }

    /**
     * Scope para ordenar por visualizações
     */
    public function scopeOrderByViews($query)
    {
        return $query->orderBy('visualizacoes', 'desc');
    }

    /**
     * Formatar visualizações
     */
    public function getFormattedViewsAttribute()
    {
        $views = $this->visualizacoes;
        
        if ($views >= 1000000000) {
            return number_format($views / 1000000000, 1) . 'B';
        }
        if ($views >= 1000000) {
            return number_format($views / 1000000, 1) . 'M';
        }
        if ($views >= 1000) {
            return number_format($views / 1000, 1) . 'K';
        }
        
        return $views;
    }

    /**
     * URL do YouTube
     */
    public function getYoutubeUrlAttribute()
    {
        return "https://www.youtube.com/watch?v={$this->youtube_id}";
    }
}

