        </div>
      </div>
    </div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const dropArea = document.querySelector('[data-drop-area]');
  const fileInput = document.querySelector('[data-file-input]');
  const fileList = document.querySelector('[data-file-list]');
  
  if (!dropArea || !fileInput) return;
  
  dropArea.addEventListener('click', () => fileInput.click());
  
  ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
    dropArea.addEventListener(eventName, e => {
      e.preventDefault();
      e.stopPropagation();
    });
  });
  
  dropArea.addEventListener('drop', (e) => {
    const files = e.dataTransfer.files;
    fileInput.files = files;
    displayFiles(files);
  });
  
  fileInput.addEventListener('change', (e) => {
    displayFiles(e.target.files);
  });
  
  function displayFiles(files) {
    fileList.innerHTML = '';
    Array.from(files).forEach(file => {
      const li = document.createElement('li');
      li.innerHTML = `<span>${file.name}</span> <small>(${(file.size/1024).toFixed(1)} KB)</small>`;
      fileList.appendChild(li);
    });
  }
});
</script>

<style>
.drop-area {
  border: 2px dashed #ccc;
  padding: 30px;
  text-align: center;
  cursor: pointer;
  border-radius: 8px;
}
.drop-area:hover { 
  border-color: #007bff;
  background-color: #f8f9fa;
}
.file-list {
  list-style: none;
  padding: 0;
}
.file-list li {
  padding: 8px;
  border: 1px solid #dee2e6;
  margin-bottom: 5px;
  border-radius: 4px;
}
</style>

    <!-- Comment Modal -->