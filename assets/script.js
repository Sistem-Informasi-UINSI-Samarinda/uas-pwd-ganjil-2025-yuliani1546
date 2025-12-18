// Preview gambar sebelum upload
const gambarInput = document.getElementById('gambarInput');
const gambarPreview = document.getElementById('gambarPreview');

if(gambarInput){
    gambarInput.addEventListener('change', function(){
        const file = this.files[0];
        if(file){
            const reader = new FileReader();
            reader.onload = function(e){
                gambarPreview.setAttribute('src', e.target.result);
                gambarPreview.style.display = 'block';
            }
            reader.readAsDataURL(file);
        } else {
            gambarPreview.style.display = 'none';
        }
    });
}

// Konfirmasi hapus (opsional, bisa pakai data-attribute)
const deleteLinks = document.querySelectorAll('a.delete-link');
deleteLinks.forEach(link => {
    link.addEventListener('click', function(e){
        if(!confirm('Apakah Anda yakin ingin menghapus data ini?')){
            e.preventDefault();
        }
    });
});
