<!DOCTYPE html>
<html>
<head>
    <title>Users List</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f8fafc;
            color: #111827;
        }

        .container {
            max-width: 900px;
            margin: 60px auto;
            background: white;
            padding: 36px;
            border: 1px solid #e5e7eb;
            border-radius: 18px;
        }

        h1 {
            margin: 0 0 8px;
            font-size: 30px;
        }

        .subtitle {
            color: #6b7280;
            margin-bottom: 26px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            color: #374151;
            font-size: 14px;
            border-bottom: 2px solid #111827;
            padding: 14px;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #e5e7eb;
        }

        .avatar {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            object-fit: cover;
            border: 1px solid #d1d5db;
        }

        .btn {
            background: #111827;
            color: white;
            padding: 9px 12px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 18px;
        }

        .pager {
            margin-top: 24px;
        }

        .pagination {
            display: flex;
            gap: 8px;
            list-style: none;
            padding: 0;
        }

        .pagination li a,
        .pagination li span {
            display: block;
            padding: 9px 13px;
            border: 1px solid #d1d5db;
            color: #111827;
            text-decoration: none;
            border-radius: 8px;
        }

        .pagination .active a,
        .pagination .active span {
            background: #2563eb;
            color: white;
            border-color: #2563eb;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Registered Users</h1>
    <p class="subtitle">Paginated user records with uploaded profile pictures.</p>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>Avatar</th>
                <th>ID</th>
                <th>Email</th>
                <th>Upload</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td>
                        <?php if (!empty($user['avatar'])): ?>
                            <img class="avatar" src="<?= base_url('uploads/' . $user['avatar']) ?>">
                        <?php else: ?>
                            <img class="avatar" src="https://placehold.co/80x80?text=User">
                        <?php endif; ?>
                    </td>

                    <td><?= esc($user['id']) ?></td>
                    <td><?= esc($user['email']) ?></td>
                    <td>
                        <a class="btn" href="<?= base_url('profile/' . $user['id']) ?>">Upload Avatar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="pager">
        <?= $pager->links() ?>
    </div>
</div>

</body>
</html>