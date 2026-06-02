<!DOCTYPE html>
<html>
<head>
    <title>Upload Profile Picture</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f8fafc;
            color: #111827;
        }

        .container {
            max-width: 520px;
            margin: 70px auto;
            background: white;
            padding: 36px;
            border: 1px solid #e5e7eb;
            border-radius: 18px;
        }

        h1 {
            margin-bottom: 8px;
            font-size: 28px;
        }

        p {
            color: #6b7280;
        }

        .avatar {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #111827;
            margin: 20px 0;
        }

        input[type="file"] {
            width: 100%;
            padding: 14px;
            border: 1px solid #d1d5db;
            border-radius: 10px;
            margin-bottom: 18px;
        }

        button, a {
            display: inline-block;
            background: #111827;
            color: white;
            padding: 13px 18px;
            border-radius: 10px;
            border: none;
            text-decoration: none;
            cursor: pointer;
        }

        .link {
            background: #2563eb;
            margin-left: 8px;
        }

        .alert {
            padding: 12px;
            margin-bottom: 16px;
            border-radius: 10px;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Profile Picture</h1>
    <p>Upload a clean profile photo for this user.</p>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert error"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <?php if (!empty($user['avatar'])): ?>
        <img class="avatar" src="<?= base_url('uploads/' . $user['avatar']) ?>">
    <?php else: ?>
        <img class="avatar" src="https://placehold.co/120x120?text=User">
    <?php endif; ?>

    <form action="<?= base_url('profile/upload/' . $user['id']) ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <input type="file" name="avatar" required>

        <button type="submit">Upload Photo</button>
        <a class="link" href="<?= base_url('users') ?>">View Users</a>
    </form>
</div>

</body>
</html>