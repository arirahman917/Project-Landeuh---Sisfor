-- Import ke database live Hostinger (u974535831_landeuh) via phpMyAdmin -> tab Impor
START TRANSACTION;

INSERT INTO `users` (`name`, `gender`, `email`, `phone`, `email_verified_at`, `password`, `role`, `status`, `created_at`, `updated_at`)
VALUES (
    'Superadmin',
    'Laki-laki',
    'landeuhriverside.s@gmail.com',
    NULL,
    NOW(),
    '$2y$12$s0t025KXlvUwPcDy.r3/M.oGbPRc7vpU18xjLJRlkL..19f1ptFjS',
    'superadmin',
    'approved',
    NOW(),
    NOW()
)
ON DUPLICATE KEY UPDATE
    `name` = VALUES(`name`),
    `password` = VALUES(`password`),
    `role` = 'superadmin',
    `status` = 'approved',
    `email_verified_at` = COALESCE(`email_verified_at`, NOW()),
    `updated_at` = NOW();

DELETE FROM `users` WHERE `email` = 'superadmin@gmail.com';
-- Jika akun lama di DB live memakai email superadmin1@gmail.com, hapus tanda "-- " pada baris di bawah:
-- DELETE FROM `users` WHERE `email` = 'superadmin1@gmail.com';

COMMIT;
