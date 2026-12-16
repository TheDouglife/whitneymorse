window.onload = function () {

let ax = axios.create({
	baseURL: 'http://159.89.51.42/info/wp-json/wp/v2/'
  });

var postsfeed = new Vue({
	el: '#newsfeed',
	
	data() {
	  return {
		posts: [],
		term: '',
		isLoading: false
	  };
	},
	
	mounted () {
	  this.isLoading = true;
	  console.log("News Posts Loaded 📚");
	  
	  
	  ax.get('posts').then(response => {
		this.posts = response.data;
		this.isLoading = false;
	  });
	}
  });
};
