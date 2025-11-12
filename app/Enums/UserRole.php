<?php

namespace App\Enums;

/**
 * Enum untuk Role Pengguna
 * Mendefinisikan role yang tersedia dalam sistem.
 */
enum UserRole: string
{
    case ADMIN = 'admin';
    case STAF = 'staf';
    case REVIEWER = 'reviewer';
    case DOSEN = 'dosen';
    case MAHASISWA = 'mahasiswa';

    /**
     * Memberikan label yang ramah untuk setiap role.
     */
    public function getLabel(): string
    {
        return match ($this) {
            self::ADMIN => 'Admin',
            self::STAF => 'Staf LPPM',
            self::REVIEWER => 'Reviewer',
            self::DOSEN => 'Dosen',
            self::MAHASISWA => 'Mahasiswa',
        };
    }
}
