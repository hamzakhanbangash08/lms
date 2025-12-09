const collapseEl = document.getElementById("collapseExample");
const showBtn = document.getElementById("showBtn");
const deleteBtn = document.getElementById("deleteBtn");

collapseEl.addEventListener("shown.bs.collapse", function () {
  showBtn.style.display = "none";
});

deleteBtn.addEventListener("click", function () {
  const collapseInstance = bootstrap.Collapse.getOrCreateInstance(collapseEl);
  collapseInstance.hide();
  showBtn.style.display = "inline-block";
});
