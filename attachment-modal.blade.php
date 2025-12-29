<!-- Attachment Modal -->
<div class="modal fade" id="attachmentModal" tabindex="-1" aria-labelledby="attachmentModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="attachmentModalLabel">Add Attachment</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="POST" enctype="multipart/form-data">
        @csrf
        <div class="modal-body">
          <div class="mb-3">
            <label for="attachments" class="form-label">Select Files</label>
            <div class="drop-zone" id="dropZone">
              <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
              <p class="text-muted">Drag & drop files here or click to browse</p>
              <input type="file" class="form-control d-none" id="attachments" name="attachments[]" multiple>
            </div>
            <div id="fileList" class="mt-3"></div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Upload</button>
        </div>
      </form>
    </div>
  </div>
</div>

<style>
.drop-zone {
  border: 2px dashed #ccc;
  border-radius: 8px;
  padding: 40px;
  text-align: center;
  cursor: pointer;
  transition: all 0.3s ease;
}
.drop-zone:hover, .drop-zone.dragover {
  border-color: #007bff;
  background-color: #f8f9fa;
}
.file-item {
  display: flex;
  align-items: center;
  padding: 8px;
  border: 1px solid #dee2e6;
  border-radius: 4px;
  margin-bottom: 5px;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const dropZone = document.getElementById('dropZone');
  const fileInput = document.getElementById('attachments');
  const fileList = document.getElementById('fileList');
  
  // Click to browse
  dropZone.addEventListener('click', () => fileInput.click());
  
  // Drag events
  dropZone.addEventListener('dragover', (e) => {
    e.preventDefault();
    dropZone.classList.add('dragover');
  });
  
  dropZone.addEventListener('dragleave', () => {
    dropZone.classList.remove('dragover');
  });
  
  dropZone.addEventListener('drop', (e) => {
    e.preventDefault();
    dropZone.classList.remove('dragover');
    
    const files = e.dataTransfer.files;
    fileInput.files = files;
    displayFiles(files);
  });
  
  // File input change
  fileInput.addEventListener('change', (e) => {
    displayFiles(e.target.files);
  });
  
  function displayFiles(files) {
    fileList.innerHTML = '';
    Array.from(files).forEach(file => {
      const fileItem = document.createElement('div');
      fileItem.className = 'file-item';
      fileItem.innerHTML = `
        <i class="fas fa-file me-2"></i>
        <span>${file.name}</span>
        <small class="text-muted ms-auto">${(file.size / 1024).toFixed(1)} KB</small>
      `;
      fileList.appendChild(fileItem);
    });
  }
});
</script>