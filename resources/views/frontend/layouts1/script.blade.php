<script src="../assets/vendor/global/global.min.js"></script>
<script src="../assets/vendor/chart-js/chart.bundle.min.js"></script>
<script src="../assets/vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>
<script src="../assets/vendor/apexchart/apexchart.js"></script>
<script src="vendor/bootstrap-datepicker-master/js/bootstrap-datepicker.min.js"></script>

<!-- Dashboard 1 -->
<script src="../assets/js/dashboard/dashboard-1.js"></script>
<script src="../assets/vendor/draggable/draggable.js"></script>
<script src="../assets/vendor/swiper/js/swiper-bundle.min.js"></script>

<script src="../assets/vendor/datatables/js/jquery.dataTables.min.js"></script>
<script src="../assets/vendor/datatables/js/dataTables.buttons.min.js"></script>
<script src="../assets/vendor/datatables/js/buttons.html5.min.js"></script>
<script src="../assets/vendor/datatables/js/jszip.min.js"></script>
<script src="../assets/js/plugins-init/datatables.init.js"></script>

<script src="../assets/vendor/bootstrap-datetimepicker/js/moment.js"></script>
<script src="../assets/vendor/bootstrap-datetimepicker/js/bootstrap-datetimepicker.min.js"></script>

<!-- Vectormap -->
<script src="../assets/vendor/jqvmap/js/jquery.vmap.min.js"></script>
<script src="../assets/vendor/jqvmap/js/jquery.vmap.world.js"></script>
<script src="../assets/vendor/jqvmap/js/jquery.vmap.usa.js"></script>

<script src="../assets/js/custom.min.js"></script>
<script src="../assets/js/deznav-init.js"></script>
<script src="../assets/js/demo.js"></script>
<!-- <script src="js/styleSwitcher.js"></script> -->





<script src="../assets/js/custom2.js"></script>
<script src="../assets/js/dashboard/profile.js"></script>
<script src="../assets/vendor/fullcalendar/js/main.min.js"></script>
<script src="../assets/js/plugins-init/fullcalendar-init.js"></script>
<!-- <script>
      jQuery(document).ready(function () {
        setTimeout(function () {
          dzSettingsOptions.version = "light";
          new dzSettings(dzSettingsOptions);

          setCookie("version", "light");
        }, 1500);
      });
    </script> -->


<!-- project page  -->
<script>
    $(document).ready(function () {

        var counters = $(".count");
        var countersQuantity = counters.length;
        var counter = [];

        for (i = 0; i < countersQuantity; i++) {
            counter[i] = parseInt(counters[i].innerHTML);
        }

        var count = function (start, value, id) {
            var localStart = start;
            setInterval(function () {
                if (localStart < value) {
                    localStart++;
                    counters[id].innerHTML = localStart;
                }
            }, 500);
        }

        for (j = 0; j < countersQuantity; j++) {
            count(0, counter[j], j);
        }
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    // Toggle Filter Card
    document.getElementById('toggleFilters').addEventListener('click', function () {
        let card = document.getElementById('filterCard');
        if (card.style.display === "none") {
            $(card).slideDown(); // smooth expand
        } else {
            $(card).slideUp(); // smooth collapse
        }
    });

    // Initialize Select2
    $(document).ready(function () {
        $('.select2').select2({
            width: '100%',
            placeholder: "Select an option",
            allowClear: true
        });
    });
</script>

<!-- Script -->
<script>
    flatpickr("#dateRangePicker", {
        mode: "range",
        dateFormat: "Y-m-d"
    });
</script>
</body>

</html>
