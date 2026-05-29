document.addEventListener("DOMContentLoaded",loadposts);
function loadposts(){
    fetch("get_posts.php")
    .then(response=>response.json())
    .then(posts=>{
        const postcontain=document.getElementById("postcontainer");
        postcontain.innerHTML="";
        posts.forEach(post=>{
            postcontain.innerHTML+=`
            <div class="postcard">
            <h2>${post.title}</h2>
            <p>${post.summary}</p>
            <small>Published at: ${post.created_at}</small>
            <br><br>
            <a href="post.php?id=${post.id}">
            <button>Read More</button>
            </a>
            </div>
            `;
        });
    });
}
