 <!--begin::Footer-->
 <footer class="app-footer">
     <!--begin::To the end-->
     <div class="float-end d-none d-sm-inline">Anything you want</div>
     <!--end::To the end-->
     <!--begin::Copyright-->
     <strong>
         Copyright &copy; 2014-2026&nbsp;
         <a href="https://adminlte.io" class="text-decoration-none">AdminLTE.io</a>.
     </strong>
     All rights reserved.
     <!--end::Copyright-->
 </footer>
 <!--end::Footer-->
 </div>
 <!--end::App Wrapper-->

 @yield('modal')

 <!--begin::Script-->
 <!--begin::Third Party Plugin(OverlayScrollbars)-->
 <script
     src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/browser/overlayscrollbars.browser.es6.min.js"
     crossorigin="anonymous"></script>
 <!--end::Third Party Plugin(OverlayScrollbars)--><!--begin::Required Plugin(popperjs for Bootstrap 5)-->
 <script
     src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
     crossorigin="anonymous"></script>
 <!--end::Required Plugin(popperjs for Bootstrap 5)--><!--begin::Required Plugin(Bootstrap 5)-->
 <script
     src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"
     crossorigin="anonymous"></script>
 <!--end::Required Plugin(Bootstrap 5)--><!--begin::Required Plugin(AdminLTE)-->
 <script src="https://cdn.jsdelivr.net/npm/admin-lte@4/dist/js/adminlte.min.js" crossorigin="anonymous"></script>
 <!--end::Required Plugin(AdminLTE)-->
 <!--begin::OverlayScrollbars Configure-->
 <script>
     const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
     const Default = {
         scrollbarTheme: 'os-theme-light',
         scrollbarAutoHide: 'leave',
         scrollbarClickScroll: true,
     };
     document.addEventListener('DOMContentLoaded', function() {
         const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);

         // Disable OverlayScrollbars on mobile devices to prevent touch interference
         const isMobile = window.innerWidth <= 992;

         if (
             sidebarWrapper &&
             globalThis.OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined &&
             !isMobile
         ) {
             OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
                 scrollbars: {
                     theme: Default.scrollbarTheme,
                     autoHide: Default.scrollbarAutoHide,
                     clickScroll: Default.scrollbarClickScroll,
                 },
             });
         }
     });
 </script>
 <!--end::OverlayScrollbars Configure-->

 <!--begin::Color Mode Toggle-->
 <!-- The light/dark/auto switcher ships in adminlte.js as the ColorMode
     module (since 4.1) — no page script needed. Only the no-flash snippet
     in <head> stays inline, because it must run before first paint. -->
 <!--end::Color Mode Toggle-->

 <!--begin::Sidebar Interactive Navigation Script-->
 <script>
     document.addEventListener('DOMContentLoaded', function () {
         // Hamburger toggle sidebar collapse
         const sidebarToggle = document.querySelector('[data-lte-toggle="sidebar"]');
         if (sidebarToggle) {
             sidebarToggle.addEventListener('click', function(e) {
                 e.preventDefault();
                 document.body.classList.toggle('sidebar-collapse');
             });
         }

         // Accordion toggle for Master Data, Transactions, Report
         document.querySelectorAll('.sidebar-menu .nav-item').forEach(function (item) {
             const link = item.querySelector(':scope > .nav-link');
             const treeview = item.querySelector(':scope > .nav-treeview');
             if (link && treeview) {
                 link.addEventListener('click', function (e) {
                     e.preventDefault();
                     e.stopPropagation();

                     const isOpen = item.classList.contains('menu-open');
                     if (isOpen) {
                         item.classList.remove('menu-open');
                         treeview.style.display = 'none';
                     } else {
                         item.classList.add('menu-open');
                         treeview.style.display = 'block';
                     }
                 });
             }
         });

         // Prevent jumping/shifting when clicking inactive placeholder sub-menu items
         document.querySelectorAll('.sidebar-menu .nav-treeview .nav-link').forEach(function (subLink) {
             subLink.addEventListener('click', function (e) {
                 const href = this.getAttribute('href');
                 if (!href || href === '#' || href === 'javascript:void(0);' || href.startsWith('javascript:')) {
                     e.preventDefault();
                     // Tidak memindahkan class active ke menu lain agar tidak pindah-pindah
                 }
             });
         });

         // Prevent page reload/jump when clicking active Products link
         const activeProductLink = document.querySelector('.sidebar-menu .nav-link.active');
         if (activeProductLink) {
             activeProductLink.addEventListener('click', function(e) {
                 e.preventDefault();
             });
         }
     });
 </script>
 <!--end::Sidebar Interactive Navigation Script-->

 <!--end::Script-->

 @stack('script')

 </body>
 <!--end::Body-->

 </html>