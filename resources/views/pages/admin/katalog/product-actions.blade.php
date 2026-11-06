<div class="cat-row-actions">
    <button type="button" class="cat-action" @click="editProduct(prod)" :aria-label="'Edit ' + prod.nama" title="Edit alat"><span class="material-symbols-outlined">edit</span></button>
    <form :action="prod.delete_url" method="POST" @submit="if (!confirm('Hapus ' + prod.nama + '? Data produk akan dihapus secara permanen.')) $event.preventDefault()">
        @csrf
        @method('DELETE')
        <button type="submit" class="cat-action cat-action-delete" :aria-label="'Hapus ' + prod.nama" title="Hapus alat"><span class="material-symbols-outlined">delete</span></button>
    </form>
</div>
