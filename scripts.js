document.addEventListener('DOMContentLoaded', function(){
  const toggle = document.getElementById('toggleAdd');
  const addForm = document.getElementById('addForm');
  const search = document.getElementById('searchInput');
  const table = document.getElementById('studentsTable');

  if (toggle){
    toggle.addEventListener('click', ()=>{ addForm.classList.toggle('hidden'); addForm.scrollIntoView({behavior:'smooth'}); });
  }

  if (search && table){
    search.addEventListener('input', ()=>{
      const q = search.value.toLowerCase().trim();
      const rows = table.querySelectorAll('tbody tr');
      rows.forEach(r => {
        const name = r.cells[0].innerText.toLowerCase();
        const subj = r.cells[1].innerText.toLowerCase();
        if (name.includes(q) || subj.includes(q)) r.style.display = '';
        else r.style.display = 'none';
      });
    });
  }
});
