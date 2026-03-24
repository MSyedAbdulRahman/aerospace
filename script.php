<script src="assets/js/stickyHeader.js"></script>
  <script src="assets/js/accordion.js"></script>
  <script src="assets/js/service.js"></script>
  <script src="assets/js/nice-select2.js"></script>
  <script src="assets/js/search.js"></script>
  <script src="assets/js/drawer.js"></script>
  <script src="assets/js/swiper-bundle.min.js"></script>
  <script src="assets/js/silder.js"></script>
  <script src="assets/js/counterup.js"></script>
  <script src="assets/js/modal.js"></script>
  <script src="assets/js/tabs.js"></script>

  <script src="assets/js/glightbox.min.js"></script>
  <script src="assets/js/scrollUp.js"></script>
  <script src="assets/js/smoothScroll.js"></script>
  <script src="assets/js/isotope.pkgd.min.js"></script>
  <script src="assets/js/filter.js"></script>
  <script src="assets/js/nice_checkbox.js"></script>
  <script src="assets/js/count.js"></script>
  <script src="assets/js/main.js"></script>

<!-- Counter Script Start -->
<script>

    let srDateString = "22/11/2026";

    let parts = srDateString.split("/");

    let day = parts[0];
    let month = parts[1] - 1;
    let year = parts[2];

    let srTarget = new Date(year, month, day).getTime();

    function srUpdate() {

        let now = new Date().getTime();

        let diff = srTarget - now;

        let days = Math.floor(diff / (1000 * 60 * 60 * 24));
        let hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        let minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));

        document.getElementById("srDays").innerText = days;
        document.getElementById("srHours").innerText = hours;
        document.getElementById("srMinutes").innerText = minutes;

    }

    setInterval(srUpdate, 1000);

</script> 
<!-- Counter Script End -->