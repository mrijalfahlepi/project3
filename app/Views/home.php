<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>MyBlog</title>

	<!-- Bootstrap CSS -->
	<link rel="stylesheet" href="<?= base_url('css/bootstrap.min.css') ?>" />
</head>

<body style="padding-top: 60px;">

	<?= $this->include('layouts/navbar'); ?>

	<div class="p-5 mb-4 bg-light rounded-3">
      <div class="container py-5">
        <h1 class="display-5 fw-bold">Selamat Datang</h1>
        <!-- <p class="col-md-8 fs-4">di laman portal berita</p> -->
        <!-- <button class="btn btn-primary btn-sm" type="button">Read more</button> -->
      </div>
    </div>

	<div class="container">
		<div class="row">
            <?php if (!empty($posts)) : ?>
                <?php foreach ($posts as $post) : ?>
                    <div class="col-md-4 my-2">
                        <div class="card h-100">
                            <div class="card-body d-flex flex-column">
                                <h5 class="h5"><a href="/post/<?= $post['slug'] ?>" class="text-decoration-none text-dark"><?= esc($post['title']) ?></a></h5>
                                <p class="text-muted small mb-2">Oleh <?= esc($post['author']) ?> &bull; <?= date('d M Y', strtotime($post['created_at'])) ?></p>
                                <p class="card-text flex-grow-1"><?= substr(strip_tags($post['content']), 0, 120) ?>...</p>
                                <div class="mt-auto">
                                    <a href="/post/<?= $post['slug'] ?>" class="btn btn-outline-primary btn-sm px-4 py-2">Baca Selengkapnya</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else : ?>
                <div class="col-12">
                    <p class="text-center text-muted">Belum ada artikel yang diterbitkan.</p>
                </div>
            <?php endif; ?>
		</div>
	</div>
	<div class="container py-4">
		<footer class="pt-3 mt-4 text-muted border-top">
			<div class="container">
				&copy; <?= Date('Y') ?>
			</div>
		</footer>
	</div>

	<!-- Jquery dan Bootsrap JS -->
	<script src="<?= base_url('js/jquery.min.js') ?>"></script>
	<script src="<?= base_url('js/bootstrap.min.js') ?>"></script>

</body>

</html>