(function(){
  var root=document.documentElement;
  function currentTheme(){return root.getAttribute('data-theme')==='dark'?'dark':'light';}
  function paint(){
    var dark=currentTheme()==='dark';
    document.querySelectorAll('[data-theme-toggle]').forEach(function(b){
      b.querySelector('.tt-icon').textContent=dark?'☀️':'🌙';
      b.querySelector('.tt-label').textContent=dark?'Açık':'Koyu';
    });
  }
  paint();
  document.querySelectorAll('[data-theme-toggle]').forEach(function(btn){
    btn.addEventListener('click',function(){
      var next=currentTheme()==='dark'?'light':'dark';
      root.setAttribute('data-theme',next);
      try{localStorage.setItem('stoktakip_theme',next);}catch(e){}
      paint();
    });
  });

  var filter=document.getElementById('filter'), sort=document.getElementById('sort'), form=document.getElementById('filterForm');
  if(filter&&sort&&form){
    function valid(sel,v){return !!v&&Array.prototype.some.call(sel.options,function(o){return o.value===v;});}
    if(!window.STOK_HAS_QUERY){
      var sf=localStorage.getItem('stoktakip_filter'), ss=localStorage.getItem('stoktakip_sort');
      var needF=valid(filter,sf)&&sf!=='all', needS=valid(sort,ss)&&ss!=='name_asc';
      if(needF||needS){
        var q=new URLSearchParams();
        if(valid(filter,sf)) q.set('filter',sf);
        if(valid(sort,ss)) q.set('sort',ss);
        location.replace('products.php?'+q.toString());
        return;
      }
    }
    filter.value=window.STOK_FILTER; sort.value=window.STOK_SORT;
    filter.addEventListener('change',function(){localStorage.setItem('stoktakip_filter',filter.value);form.submit();});
    sort.addEventListener('change',function(){localStorage.setItem('stoktakip_sort',sort.value);form.submit();});
  }
  document.querySelectorAll('[data-autohide]').forEach(function(el){
    setTimeout(function(){el.style.opacity='0';setTimeout(function(){el.remove();},400);},4000);
  });
})();
