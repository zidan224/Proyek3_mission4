<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courses</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">MyApp</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link" href="<?= site_url('dashboard') ?>">Dashboard</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" href="<?= site_url('courses') ?>">Courses</a>
        </li>
      </ul>
    </div>
    <div class="d-flex align-items-center gap-3">
      <span class="navbar-text text-white">
        Halo, <b><?= session()->get('full_name') ?: session()->get('username') ?></b>
      </span>
      <a href="<?= site_url('logout') ?>" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-4">
    <h2>Daftar Courses 📚</h2>

    <?php if (session()->getFlashdata('message')): ?>
        <div class="alert alert-success mt-3"><?= session()->getFlashdata('message') ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger mt-3"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <form id="course-form" action="<?= site_url('courses/enrollMultiple'); ?>" method="post">
        <?php if (!empty($courses)): ?>
            <ul class="list-group">
                <?php foreach ($courses as $course): ?>
                    <li class="list-group-item">
                        <div class="form-check">
                             <input class="form-check-input course-checkbox" type="checkbox" name="courses[]" value="<?= $course['id']; ?>" data-sks="<?= $course['sks']; ?>" id="course-<?= $course['id']; ?>">
                            <label class="form-check-label" for="course-<?= $course['id']; ?>">
                                <?= esc($course['course_name']); ?>
                            </label>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
            <div class="mt-3">
                <p>Total SKS yang dipilih: <b id="total-sks-display">0</b></p>
            </div>
            
            <div id="validation-message" class="alert alert-danger d-none mt-3" role="alert">
                Pilih setidaknya satu course sebelum submit!
            </div>

            <div class="mt-4">
                <button type="submit" id="enroll-button" class="btn btn-primary">Submit Pilihan</button>
            </div>
        <?php else: ?>
            <p class="text-center">Belum ada course tersedia.</p>
        <?php endif; ?>
    </form>
    
    <a href="<?= site_url('dashboard') ?>" class="btn btn-secondary mt-3">Kembali</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('assets/js/courses.js') ?>"></script>

</body>
</html>