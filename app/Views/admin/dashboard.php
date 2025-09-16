<div class="card" style="background:linear-gradient(120deg,#e0eaff 0%,#f8f9fa 100%);box-shadow:0 4px 16px rgba(0,123,255,0.08);">
    <div style="display:flex;align-items:center;justify-content:space-between;">
        <h2 style="margin-top:0; color:#007bff;">Admin Dashboard</h2>
        <span style="background:#007bff;color:#fff;padding:6px 18px;border-radius:20px;font-weight:500;">Admin</span>
    </div>
    <h3 style="margin-bottom:10px;color:#0056b3;">Tambah Course</h3>
    <form method="post" action="/admin/addCourse" style="display:grid;grid-template-columns:1fr 1fr;gap:12px;max-width:500px;margin:0 auto;">
        <input type="text" name="course_code" placeholder="Kode" required style="margin-bottom:8px;">
        <input type="text" name="course_name" placeholder="Nama" required style="margin-bottom:8px;">
        <textarea name="description" placeholder="Deskripsi" style="margin-bottom:8px;grid-column:span 2;"></textarea>
        <button type="submit" class="btn" style="grid-column:span 2;">Tambah</button>
    </form>
    <hr style="margin:32px 0;">
    <h3 style="color:#0056b3;">Enroll Student ke Course</h3>
    <form method="post" action="/admin/enrollStudent" style="display:flex;gap:12px;align-items:center;max-width:500px;margin:0 auto;">
        <select name="student_id" required style="padding:8px;border-radius:6px;">
            <option value="">Pilih Student</option>
            <?php foreach($students as $s): ?>
                <option value="<?= $s['id'] ?>"><?= $s['username'] ?> (<?= $s['nim'] ?? 'N/A' ?>)</option>
            <?php endforeach; ?>
        </select>
        <select name="course_id" required style="padding:8px;border-radius:6px;">
            <option value="">Pilih Course</option>
            <?php foreach($courses as $c): ?>
                <option value="<?= $c['id'] ?>"><?= $c['course_code'] ?> - <?= $c['course_name'] ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn">Enroll</button>
    </form>
</div>

<div class="card" style="background:linear-gradient(120deg,#f8f9fa 0%,#e0eaff 100%);">
    <h3 style="margin-top:0; color:#007bff;">Daftar Courses</h3>
    <table class="table">
        <tr>
            <th>Kode</th>
            <th>Nama</th>
            <th>Deskripsi</th>
            <th>Aksi</th>
        </tr>
        <?php foreach($courses as $c): ?>
        <tr style="background:#f4faff;">
            <td><b><?= $c['course_code'] ?></b></td>
            <td><?= $c['course_name'] ?></td>
            <td><?= $c['description'] ?></td>
            <td>
                <form method="post" action="/admin/deleteCourse" style="display:inline;">
                    <input type="hidden" name="course_id" value="<?= $c['id'] ?>">
                    <button type="submit" class="btn" style="background:#dc3545;">Delete</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

<div class="card" style="background:linear-gradient(120deg,#e0eaff 0%,#f8f9fa 100%);">
    <h3 style="margin-top:0; color:#007bff;">Daftar Students</h3>
    <table class="table">
        <tr>
            <th>Username</th>
            <th>NIM</th>
            <th>Aksi</th>
        </tr>
        <?php foreach($students as $s): ?>
        <tr>
            <td><b><?= $s['username'] ?></b></td>
            <td><?= $s['nim'] ?? 'N/A' ?></td>
            <td>
                <form method="post" action="/admin/deleteStudent" style="display:inline;">
                    <input type="hidden" name="student_id" value="<?= $s['id'] ?>">
                    <button type="submit" class="btn" style="background:#dc3545;">Delete</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
