<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Category;

final class CategoryController extends BaseController
{
    public function index(): void
    {
        $editing = null;
        $editId = safe_int($_GET['edit'] ?? 0);
        if ($editId > 0) {
            $editing = Category::find($editId);
        }

        $this->render('admin/categories/index', [
            'title' => 'Kategori E-Book',
            'pageDescription' => 'Kelola kategori koleksi publikasi DPR RI.',
            'categories' => Category::allWithCounts(),
            'editing' => $editing,
        ], 'layouts/admin');
    }

    public function store(): void
    {
        $data = $this->validate([
            'name' => 'required|string|max:120',
            'description' => 'max:500',
        ], '/admin/kategori');

        if (Category::nameExists((string) $data['name'])) {
            set_old_input($_POST);
            flash('error', 'Nama kategori tersebut sudah ada.');
            redirect('/admin/kategori');
        }

        $categoryId = Category::create(
            (string) $data['name'],
            $this->uniqueSlug((string) $data['name']),
            $data['description'] ?? null
        );

        clear_old_input();
        log_activity('category.create', 'Menambahkan kategori: ' . $data['name'], 'category', $categoryId);
        flash('success', 'Kategori berhasil ditambahkan.');
        redirect('/admin/kategori');
    }

    public function update(string $id): void
    {
        $category = Category::find((int) $id);
        if ($category === null) {
            abort(404, 'Kategori tidak ditemukan.');
        }

        $data = $this->validate([
            'name' => 'required|string|max:120',
            'description' => 'max:500',
        ], '/admin/kategori?edit=' . (int) $category['id']);

        if (Category::nameExists((string) $data['name'], (int) $category['id'])) {
            set_old_input($_POST);
            flash('error', 'Nama kategori tersebut sudah ada.');
            redirect('/admin/kategori?edit=' . (int) $category['id']);
        }

        Category::update(
            (int) $category['id'],
            (string) $data['name'],
            $this->uniqueSlug((string) $data['name'], (int) $category['id']),
            $data['description'] ?? null
        );

        clear_old_input();
        log_activity('category.update', 'Memperbarui kategori: ' . $data['name'], 'category', (int) $category['id']);
        flash('success', 'Kategori berhasil diperbarui.');
        redirect('/admin/kategori');
    }

    public function destroy(string $id): void
    {
        $category = Category::find((int) $id);
        if ($category === null) {
            abort(404, 'Kategori tidak ditemukan.');
        }

        Category::delete((int) $category['id']);
        log_activity('category.delete', 'Menghapus kategori: ' . $category['name'], 'category', (int) $category['id']);
        flash('success', 'Kategori dihapus. E-book terkait menjadi tanpa kategori.');
        redirect('/admin/kategori');
    }

    private function uniqueSlug(string $name, ?int $exceptId = null): string
    {
        $base = slugify($name);
        $slug = $base;
        $counter = 2;

        while (Category::slugExists($slug, $exceptId)) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
