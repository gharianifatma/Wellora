utils.loadData();
const table = document.getElementById('doctorsTable');
const search = document.getElementById('searchDoctor');
function renderDoctors(){
 table.replaceChildren();
 for(const doctor of mockData.doctors){
 if(![doctor.name,doctor.email,doctor.specialty].join(' ').toLowerCase().includes(search.value.toLowerCase())) continue;
 const row=table.insertRow();
 for(const val of [doctor.name,doctor.email,doctor.specialty,doctor.phone,doctor.rating??'']) row.insertCell().textContent=val??'';
 const btn=document.createElement('button'); btn.className='btn btn-danger'; btn.textContent='Remove (demo)'; btn.onclick=()=>{if(confirm('Remove demo doctor?')){utils.deleteDoctor(doctor.id);renderDoctors();}}; row.insertCell().append(btn);
 }
}
search.addEventListener('input',renderDoctors);renderDoctors();
