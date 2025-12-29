document.addEventListener('DOMContentLoaded', function() {
  const dropZone = document.getElementById('dropZone');
  const fileInput = document.getElementById('attachments');
  const fileList = document.getElementById('fileList');
  
  if (!dropZone || !fileInput) return;
  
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
    if (!fileList) return;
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
  
  // Delete confirmation
  document.querySelectorAll('.delete-document-form').forEach(form => {
    form.addEventListener('submit', function(e) {
      if (!confirm('Are you sure you want to delete this file?')) {
        e.preventDefault();
      }
    });
  });
});