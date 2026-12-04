const form=document.getElementById('formAluno');
function preview(){
 const data=Object.fromEntries(['aluno','conteudo','cor','acao','especial'].map(k=>[k,form.elements[k].value]));
 document.getElementById('jsonPreview').textContent=JSON.stringify(data,null,2);
 document.getElementById('previewAluno').textContent=data.aluno||'Sua bancada';
 document.getElementById('previewItem').textContent=data.conteudo||'Seu item';
 document.getElementById('preview').style.backgroundColor=data.cor;
 form.elements.conteudo.required=data.acao==='despachar';
}
form.addEventListener('input',preview);
form.addEventListener('submit',()=>{document.getElementById('enviar').disabled=true;document.getElementById('enviar').textContent='Enviando…';});
preview();
