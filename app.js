$(function(){
  const photo='profile-photo.jpg';
  $('#nav-photo, #hero-photo, #lightbox-photo').attr('src',photo);
  $('#open-photo, #open-photo-large').on('click',function(){
    $('#photo-lightbox').addClass('open').attr('aria-hidden','false');
  });
  $('#close-photo, #photo-lightbox').on('click',function(event){
    if(event.target===event.currentTarget){
      $('#photo-lightbox').removeClass('open').attr('aria-hidden','true');
    }
  });
  $(document).on('keydown',function(event){
    if(event.key==='Escape') $('#photo-lightbox').removeClass('open').attr('aria-hidden','true');
  });
});
