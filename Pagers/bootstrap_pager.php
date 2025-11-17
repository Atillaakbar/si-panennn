<!-- Awal: CSS Kustom untuk Paginasi Modern -->
<style>
    .custom-pagination .page-item .page-link {
        border-radius: 50%; /* Membuat tombol menjadi lingkaran */
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 4px;
        border: none;
        color: #0d6efd;
        background-color: #eef2f7; /* Warna latar yang lembut */
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .custom-pagination .page-item.active .page-link {
        background: linear-gradient(45deg, #3498db, #2980b9);
        color: #fff;
        box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
        transform: translateY(-3px);
    }

    .custom-pagination .page-item:not(.active) .page-link:hover {
        background-color: #dbe5f1;
        transform: translateY(-3px);
    }

    .custom-pagination .page-item.disabled .page-link {
        background-color: #f8f9fa;
        color: #adb5bd;
    }

    /* Menghilangkan teks "First" dan "Last" untuk desain yang lebih bersih */
    .sr-only {
        position: absolute;
        width: 1px;
        height: 1px;
        padding: 0;
        margin: -1px;
        overflow: hidden;
        clip: rect(0, 0, 0, 0);
        white-space: nowrap;
        border: 0;
    }
</style>
<!-- Akhir: CSS Kustom -->

<?php $pager->setSurroundCount(1); // Mengurangi jumlah nomor di sekitar halaman aktif ?>

<nav aria-label="Page navigation" class="custom-pagination">
    <ul class="pagination justify-content-end">
        <?php if ($pager->hasPrevious()) : ?>
            <li class="page-item">
                <a class="page-link" href="<?= $pager->getFirst() ?>" aria-label="<?= lang('Pager.first') ?>">
                    <i class="fas fa-angle-double-left"></i>
                </a>
            </li>
            <li class="page-item">
                <a class="page-link" href="<?= $pager->getPrevious() ?>" aria-label="<?= lang('Pager.previous') ?>">
                    <i class="fas fa-angle-left"></i>
                </a>
            </li>
        <?php endif ?>

        <?php foreach ($pager->links() as $link) : ?>
            <li class="page-item <?= $link['active'] ? 'active' : '' ?>">
                <a class="page-link" href="<?= $link['uri'] ?>">
                    <?= $link['title'] ?>
                </a>
            </li>
        <?php endforeach ?>

        <?php if ($pager->hasNext()) : ?>
            <li class="page-item">
                <a class="page-link" href="<?= $pager->getNext() ?>" aria-label="<?= lang('Pager.next') ?>">
                    <i class="fas fa-angle-right"></i>
                </a>
            </li>
            <li class="page-item">
                <a class="page-link" href="<?= $pager->getLast() ?>" aria-label="<?= lang('Pager.last') ?>">
                    <i class="fas fa-angle-double-right"></i>
                </a>
            </li>
        <?php endif ?>
    </ul>
</nav>

