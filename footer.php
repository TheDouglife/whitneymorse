
<!-- Roll Credits -->

<footer class="end-of-show footer">
      <div class="text-center">
        <p><span>Copyright 2020-2025 Whitney Morse. All Rights Reserved.</span></p>
        <p><span>Built by <a href="https://douglife.com" title="Douglife Marketing" target="_new">Douglife</a></span></p>
      </div>
    </footer>
</div>
</body>
<script src="./../../assets/js/canvas.js"></script>
<script src="./../../assets/js/instafeed.js"></script>
<script>
    (function(){
        new InstagramFeed({
            'username': 'whitneyalicemorse',
            'container': document.getElementById("instafeed1"),
            'display_profile': false,
            'display_biography': false,
            'display_gallery': true,
            'callback': null,
            'styling': true,
            'items': 1,
            'items_per_row': 1,
            'margin': 1,
            'lazy_load': true,
        'on_error': console.error,
        'host': "https://images" + ~~(Math.random() * 3333) + "-focus-opensocial.googleusercontent.com/gadgets/proxy?container=none&url=https://www.instagram.com/",
        'cache_time': 660
        });
    })();
</script>
</html>
