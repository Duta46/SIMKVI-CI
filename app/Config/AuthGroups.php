<?php

declare(strict_types=1);

/**
 * This file is part of CodeIgniter Shield.
 *
 * (c) CodeIgniter Foundation <admin@codeigniter.com>
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 */

namespace Config;

use CodeIgniter\Shield\Config\AuthGroups as ShieldAuthGroups;

class AuthGroups extends ShieldAuthGroups
{
    /**
     * --------------------------------------------------------------------
     * Default Group
     * --------------------------------------------------------------------
     * The group that a newly registered user is added to.
     */
    public string $defaultGroup = 'user';

    /**
     * --------------------------------------------------------------------
     * Groups
     * --------------------------------------------------------------------
     * An associative array of the available groups in the system, where the keys
     * are the group names and the values are arrays of the group info.
     *
     * Whatever value you assign as the key will be used to refer to the group
     * when using functions such as:
     *      $user->addGroup('superadmin');
     *
     * @var array<string, array<string, string>>
     *
     * @see https://codeigniter4.github.io/shield/quick_start_guide/using_authorization/#change-available-groups for more info
     */
    public array $groups = [
        'superadmin' => [
            'title'       => 'Super Admin',
            'description' => 'Memiliki kontrol penuh terhadap sistem.',
        ],
        'pimpinan' => [
            'title'       => 'Pimpinan',
            'description' => 'Akses pimpinan untuk memantau data.',
        ],
        'kaprodi' => [
            'title'       => 'Ketua Program Studi',
            'description' => 'Mengelola data di tingkat program studi.',
        ],
        'user' => [
            'title'       => 'User',
            'description' => 'Pengguna umum.',
        ],
    ];

    /**
     * --------------------------------------------------------------------
     * Permissions
     * --------------------------------------------------------------------
     * The available permissions in the system.
     *
     * If a permission is not listed here it cannot be used.
     */
    public array $permissions = [
        'admin.access'        => 'Dapat mengakses area admin',
        'admin.settings'      => 'Dapat mengakses pengaturan sistem',
        'users.manage-admins' => 'Dapat mengelola admin lain',
        'users.create'        => 'Dapat membuat user baru',
        'users.edit'          => 'Dapat mengubah user',
        'users.delete'        => 'Dapat menghapus user',
        'data.view'           => 'Dapat melihat data',
        'data.manage'         => 'Dapat mengelola data',
    ];

    /**
     * --------------------------------------------------------------------
     * Permissions Matrix
     * --------------------------------------------------------------------
     * Maps permissions to groups.
     *
     * This defines group-level permissions.
     */
    public array $matrix = [
        'superadmin' => [
            'admin.*',
            'users.*',
            'data.*',
        ],
        'pimpinan' => [
            'admin.access',
            'data.view',
        ],
        'kaprodi' => [
            'admin.access',
            'data.*',
        ],
        'dosen' => [
            'data.view',
        ],
        'user' => [],
    ];
}
