<?php

namespace Database\Seeders;

use App\Models\Music;
use App\Models\Suggestion;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TestDataSeeder extends Seeder
{
    /**
     * Run the database seeds for testing.
     */
    public function run(): void
    {
        // Create test admin user
        $admin = User::create([
            'name' => 'Test Admin',
            'email' => 'admin@test.com',
            'password' => Hash::make('password'),
        ]);

        // Create test regular user
        $user = User::create([
            'name' => 'Test User',
            'email' => 'user@test.com',
            'password' => Hash::make('password'),
        ]);

        // Create approved test musics
        $approvedMusics = [
            [
                'titulo' => 'Test Music 1',
                'visualizacoes' => 1000000,
                'youtube_id' => 'test123',
                'thumb' => 'https://img.youtube.com/vi/test123/hqdefault.jpg',
                'approved' => true,
            ],
            [
                'titulo' => 'Test Music 2',
                'visualizacoes' => 2000000,
                'youtube_id' => 'test456',
                'thumb' => 'https://img.youtube.com/vi/test456/hqdefault.jpg',
                'approved' => true,
            ],
            [
                'titulo' => 'Test Music 3',
                'visualizacoes' => 3000000,
                'youtube_id' => 'test789',
                'thumb' => 'https://img.youtube.com/vi/test789/hqdefault.jpg',
                'approved' => true,
            ],
            [
                'titulo' => 'Test Music 4',
                'visualizacoes' => 4000000,
                'youtube_id' => 'test101',
                'thumb' => 'https://img.youtube.com/vi/test101/hqdefault.jpg',
                'approved' => true,
            ],
            [
                'titulo' => 'Test Music 5',
                'visualizacoes' => 5000000,
                'youtube_id' => 'test202',
                'thumb' => 'https://img.youtube.com/vi/test202/hqdefault.jpg',
                'approved' => true,
            ],
            [
                'titulo' => 'Test Music 6',
                'visualizacoes' => 6000000,
                'youtube_id' => 'test303',
                'thumb' => 'https://img.youtube.com/vi/test303/hqdefault.jpg',
                'approved' => true,
            ],
        ];

        foreach ($approvedMusics as $music) {
            Music::create($music);
        }

        // Create unapproved test music
        Music::create([
            'titulo' => 'Unapproved Test Music',
            'visualizacoes' => 100000,
            'youtube_id' => 'unapproved123',
            'thumb' => 'https://img.youtube.com/vi/unapproved123/hqdefault.jpg',
            'approved' => false,
        ]);

        // Create test suggestions with different statuses
        $suggestions = [
            [
                'titulo' => 'Pending Suggestion 1',
                'visualizacoes' => 500000,
                'youtube_id' => 'suggestion1',
                'thumb' => 'https://img.youtube.com/vi/suggestion1/hqdefault.jpg',
                'youtube_url' => 'https://www.youtube.com/watch?v=suggestion1',
                'status' => 'pending',
                'rejection_reason' => null,
            ],
            [
                'titulo' => 'Pending Suggestion 2',
                'visualizacoes' => 750000,
                'youtube_id' => 'suggestion2',
                'thumb' => 'https://img.youtube.com/vi/suggestion2/hqdefault.jpg',
                'youtube_url' => 'https://www.youtube.com/watch?v=suggestion2',
                'status' => 'pending',
                'rejection_reason' => null,
            ],
            [
                'titulo' => 'Approved Suggestion',
                'visualizacoes' => 1000000,
                'youtube_id' => 'approved_sugg',
                'thumb' => 'https://img.youtube.com/vi/approved_sugg/hqdefault.jpg',
                'youtube_url' => 'https://www.youtube.com/watch?v=approved_sugg',
                'status' => 'approved',
                'rejection_reason' => null,
            ],
            [
                'titulo' => 'Rejected Suggestion',
                'visualizacoes' => 250000,
                'youtube_id' => 'rejected_sugg',
                'thumb' => 'https://img.youtube.com/vi/rejected_sugg/hqdefault.jpg',
                'youtube_url' => 'https://www.youtube.com/watch?v=rejected_sugg',
                'status' => 'rejected',
                'rejection_reason' => 'Conteúdo não adequado',
            ],
        ];

        foreach ($suggestions as $suggestion) {
            Suggestion::create($suggestion);
        }
    }
}
