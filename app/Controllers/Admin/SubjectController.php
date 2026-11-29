<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Subject;

final class SubjectController extends BaseController
{
    public function index(): void
    {
        $editing = null;
        $editId = safe_int($_GET['edit'] ?? 0);
        if ($editId > 0) {
            $editing = Subject::find($editId);
        }

        $this->render('admin/subjects/index', [
            'title' => 'Bidang Kajian',
            'pageDescription' => 'Kelola subbidang kajian yang digunakan untuk memetakan minat mahasiswa dan e-book.',
            'subjectsByField' => Subject::groupedByFieldWithCounts(),
            'fields' => Subject::fields(),
            'editing' => $editing,
        ], 'layouts/admin');
    }

    public function store(): void
    {
        $fields = Subject::fields();
        $data = $this->validate([
            'name' => 'required|string|max:120',
            'field' => 'required|in:' . implode(',', $fields),
            'description' => 'max:500',
        ], '/admin/bidang');

        if (Subject::nameExists((string) $data['name'])) {
            set_old_input($_POST);
            flash('error', 'Nama bidang kajian tersebut sudah ada.');
            redirect('/admin/bidang');
        }

        $subjectId = Subject::create(
            (string) $data['name'],
            $this->uniqueSlug((string) $data['name']),
            (string) $data['field'],
            $data['description'] ?? null
        );

        clear_old_input();
        log_activity('subject.create', 'Menambahkan bidang kajian: ' . $data['name'], 'subject', $subjectId);
        flash('success', 'Bidang kajian berhasil ditambahkan.');
        redirect('/admin/bidang');
    }

    public function update(string $id): void
    {
        $subject = Subject::find((int) $id);
        if ($subject === null) {
            abort(404, 'Bidang kajian tidak ditemukan.');
        }

        $fields = Subject::fields();
        $data = $this->validate([
            'name' => 'required|string|max:120',
            'field' => 'required|in:' . implode(',', $fields),
            'description' => 'max:500',
        ], '/admin/bidang?edit=' . (int) $subject['id']);

        if (Subject::nameExists((string) $data['name'], (int) $subject['id'])) {
            set_old_input($_POST);
            flash('error', 'Nama bidang kajian tersebut sudah ada.');
            redirect('/admin/bidang?edit=' . (int) $subject['id']);
        }

        Subject::update(
            (int) $subject['id'],
            (string) $data['name'],
            $this->uniqueSlug((string) $data['name'], (int) $subject['id']),
            (string) $data['field'],
            $data['description'] ?? null
        );

        clear_old_input();
        log_activity('subject.update', 'Memperbarui bidang kajian: ' . $data['name'], 'subject', (int) $subject['id']);
        flash('success', 'Bidang kajian berhasil diperbarui.');
        redirect('/admin/bidang');
    }

    public function destroy(string $id): void
    {
        $subject = Subject::find((int) $id);
        if ($subject === null) {
            abort(404, 'Bidang kajian tidak ditemukan.');
        }

        Subject::delete((int) $subject['id']);
        log_activity('subject.delete', 'Menghapus bidang kajian: ' . $subject['name'], 'subject', (int) $subject['id']);
        flash('success', 'Bidang kajian dihapus dari e-book dan minat mahasiswa terkait.');
        redirect('/admin/bidang');
    }

    private function uniqueSlug(string $name, ?int $exceptId = null): string
    {
        $base = slugify($name);
        $slug = $base;
        $counter = 2;

        while (Subject::slugExists($slug, $exceptId)) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
