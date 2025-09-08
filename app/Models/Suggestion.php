<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Suggestion extends Model
{
    use HasFactory;

    protected $fillable = [
        'titulo',
        'visualizacoes',
        'youtube_id',
        'thumb',
        'youtube_url',
        'status',
        'rejection_reason'
    ];

    protected $casts = [
        'visualizacoes' => 'integer',
    ];

    /**
     * Scope para sugestões pendentes
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope para sugestões aprovadas
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * Scope para sugestões rejeitadas
     */
    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    /**
     * Aprovar sugestão
     */
    public function approve()
    {
        $this->update(['status' => 'approved']);
        
        // Criar música aprovada
        Music::create([
            'titulo' => $this->titulo,
            'visualizacoes' => $this->visualizacoes,
            'youtube_id' => $this->youtube_id,
            'thumb' => $this->thumb,
            'approved' => true
        ]);
    }

    /**
     * Rejeitar sugestão
     */
    public function reject($reason = null)
    {
        $this->update([
            'status' => 'rejected',
            'rejection_reason' => $reason
        ]);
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
}

