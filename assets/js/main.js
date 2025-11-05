document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.getElementById('sidebarMenu');
    const toggle = document.getElementById('sidebarToggle');
    const closeBtn = document.getElementById('sidebarClose');

    toggle.addEventListener('click', () => sidebar.style.display='block');
    closeBtn.addEventListener('click', () => sidebar.style.display='none');

    window.openCase = function(id){
        alert('Modal or detail view for '+id+' would open here.');
    };
});
