<form action="<?= base_url('admin/guru/import'); ?>"
      method="POST"
      enctype="multipart/form-data">

    <label class="block mb-2 font-semibold">
        Upload CSV / XLSX Guru
    </label>

    <input type="file" name="file_guru" required
           accept=".csv,.xlsx"
           class="mb-4">

    <button type="submit"
            class="bg-blue-600 text-white px-4 py-2 rounded">
        Import Data
    </button>
</form>
