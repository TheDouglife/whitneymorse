(function(){
    var endpoint = "https://doughelp.online/help/wp-json/wp/v2",
        itemsPerPage = 1,
        vm;
  
  
    Vue.directive('thumb', function (val) {
  
      if(!val) return;
      var el = this.el;
  
      Vue.http.jsonp(endpoint+"/media", {include:val},{jsonp: "_jsonp"}).then(function (response) {
        if(!response.data[0]) return;
        el.style.backgroundImage = "url("+response.data[0].media_details.sizes.thumbnail.source_url+")";
      });
  
    });
  
    vm = new Vue({
      el: '#post_feed',
      data: {
        items: [],
        loading: true,
        showed: itemsPerPage
      },
      methods:{
        showMore:function(){
          this.showed+=itemsPerPage;
        }
      },
      ready:function(){
        this.$http.jsonp(endpoint+"/categories", {per_page:1},{jsonp: "_jsonp"}).then(function (response) {
            vm.items = response.data;
            vm.loading = false;
        });
      }
    });
  
  })();