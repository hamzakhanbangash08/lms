document.addEventListener('DOMContentLoaded', function() {
  const dropArea = document.querySelector('[data-drop-area]');
  const fileInput = document.querySelector('[data-file-input]');
  const fileList = document.querySelector('[data-file-list]');
  
  if (!dropArea || !fileInput) return;
  
  // Click to browse
  dropArea.addEventListener('click', () => fileInput.click());
  
  // Drag events
  ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
    dropArea.addEventListener(eventName, preventDefaults, false);
  });
  
  function preventDefaults(e) {
    e.preventDefault();
    e.stopPropagation();
  }
  
  ['dragenter', 'dragover'].forEach(eventName => {
    dropArea.addEventListener(eventName, highlight, false);
  });
  
  ['dragleave', 'drop'].forEach(eventName => {
    dropArea.addEventListener(eventName, unhighlight, false);
  });
  
  function highlight() {
    dropArea.style.backgroundColor = '#f8f9fa';
    dropArea.style.borderColor = '#007bff';
  }
  
  function unhighlight() {
    dropArea.style.backgroundColor = '';
    dropArea.style.borderColor = '';
  }
  
  dropArea.addEventListener('drop', handleDrop, false);
  
  function handleDrop(e) {
    const dt = e.dataTransfer;
    const files = dt.files;
    
    fileInput.files = files;
    displayFiles(files);
  }
  
  fileInput.addEventListener('change', (e) => {
    displayFiles(e.target.files);
  });
  
  function displayFiles(files) {
    fileList.innerHTML = '';
    Array.from(files).forEach(file => {
      const li = document.createElement('li');
      li.className = 'list-group-item d-flex justify-content-between align-items-center';
      li.innerHTML = `
        <span><i class="fas fa-file me-2"></i>${file.name}</span>
        <small class="text-muted">${(file.size / 1024).toFixed(1)} KB</small>
      `;
      fileList.appendChild(li);
    });
  }
});