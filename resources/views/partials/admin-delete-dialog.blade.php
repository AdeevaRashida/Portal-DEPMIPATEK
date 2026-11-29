<dialog id="delete-dialog" class="admin-dialog" aria-labelledby="delete-title">
    <div class="admin-dialog-body">
        <h2 id="delete-title">Hapus data ini?</h2>
        <p><strong id="delete-name"></strong> akan dihapus permanen dan tidak bisa dikembalikan.</p>

        <form method="POST" id="delete-form" action="">
            @csrf
            @method('DELETE')
            <div class="admin-dialog-actions">
                <button type="button" class="btn admin-btn-outline" id="delete-cancel">Batal</button>
                <button type="submit" class="btn admin-btn-delete">Hapus</button>
            </div>
        </form>
    </div>
</dialog>
