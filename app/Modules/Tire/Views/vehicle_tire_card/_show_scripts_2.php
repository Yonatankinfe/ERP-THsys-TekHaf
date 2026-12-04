<script>
if(window.TomSelect){const select=document.getElementById('card-vehicle');if(select&&!select.tomselect)new TomSelect(select,{create:false,allowEmptyOption:true});}
document.body.addEventListener('htmx:afterSwap',(event)=>{if(event.detail?.target?.id==='modals-container'){const modal=document.querySelector('#modals-container #modal');if(modal){requestAnimationFrame(()=>{modal.classList.add('show');document.querySelector('#modal-backdrop')?.classList.add('show');});}}});
document.body.addEventListener('htmx:beforeSwap',(event)=>{if(event.detail.xhr.status===422&&event.detail.target?.id==='modal-response')event.detail.shouldSwap=true;});
document.body.addEventListener('htmx:afterRequest',(event)=>{const token=event.detail?.xhr?.getResponseHeader('X-CSRF-TOKEN');if(token)document.querySelectorAll('input[name="<?= csrf_token() ?>"]').forEach((input)=>input.value=token);});
function closeTireAssignmentModal(){document.querySelector('#modals-container #modal')?.classList.remove('show');document.querySelector('#modal-backdrop')?.classList.remove('show');setTimeout(()=>{document.getElementById('modals-container').innerHTML='';},150);}
</script>
