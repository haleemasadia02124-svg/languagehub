<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Language Hub</title>
<link rel="shortcut icon" href="codinglogo.png" type="image/x-icon">

<style>
*{
    box-sizing: border-box;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* HEADER */
header{
    text-align: center;
    padding: 25px;
    background: linear-gradient(to right, #2ecc71, #27ae60);
    color: white;
}
header p{
    font-size: 18px;
}

/* NAVBAR */
nav{
    background-color: #e3f2fd;
    padding: 12px;
    text-align: center;
}
nav a{
    text-decoration: none;
    color: #2e7d32;
    padding: 10px 15px;
    margin: 5px;
    font-weight: bold;
}
nav a:hover{
    background-color: #2ecc71;
    color: white;
    border-radius: 5px;
}

/* LAYOUT */
.container{
    display: flex;
    max-width: 95%;
    margin: auto;
    padding: 20px;
    gap: 20px;
}

main{
    flex: 3;
}

/* ARTICLE CARDS */
article{
    background-color: #ffffff;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    margin-bottom: 25px;
    overflow: hidden;
}
article img{
    width: 100%;
    height: 220px;
    object-fit: cover;
}
article .content{
    padding: 20px;
}
article h1{
    color: #2e7d32;
}
article p{
    color: #444;
    text-align: justify;
    line-height: 1.7;
}

/* SIDEBAR */
aside{
    flex: 1;
    background-color: #f5f5f5;
    padding: 20px;
    border-radius: 10px;
}
aside h2{
    color: #2e7d32;
    border-bottom: 2px solid #2ecc71;
    padding-bottom: 5px;
}
aside ul{
    list-style: none;
    padding-left: 0;
}
aside ul li{
    margin: 10px 0;
}
aside ul li a{
    text-decoration: none;
    color: #333;
}
aside ul li a:hover{
    color: #2ecc71;
}

/* IFRAME */
iframe{
    margin: 30px auto;
    display: block;
    border-radius: 10px;
}

/* FOOTER */
footer{
    
     background: linear-gradient(to right, #2ecc71, #27ae60);
    color: white;
    text-align: center;
    padding: 12px;
}
</style>
</head>

<body>

<header>
    <h1>Welcome To Language Hub</h1>
    <p>One Platform, Many Programming Languages</p>
</header>

<nav>
    <a href="https://www.w3schools.com/html/" target="_blank">HTML</a>
    <a href="https://www.w3schools.com/css/" target="_blank">CSS</a>
    <a href="https://www.w3schools.com/js/" target="_blank">JavaScript</a>
    <a href="https://www.typescriptlang.org/" target="_blank">TypeScript</a>
    <a href="https://www.w3schools.com/php/" target="_blank">PHP</a>
</nav>

<div class="container">
<main>

<!-- HTML -->
<article>
<img src="https://images.unsplash.com/photo-1542831371-d531d36971e6" alt="HTML">
<div class="content">
<h1>HTML</h1>
<p>HTML stands for HyperText Markup Language. It is 
					used to design the web pages. With the help of HTML, 
					you can create a complete website structure. HTML 
					is the combination of Hypertext and Markup language. 
					Hypertext defines the link between the web pages 
					and markup language defines the text document within 
					the tag that define the structure of web pages. 
</p>
</div>
</article>

<!-- CSS -->
<article>
<img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f" alt="CSS">
<div class="content">
<h1>CSS</h1>
<p>CSS (Cascading Style Sheets) is used to styles web 
					pages. Cascading Style Sheets are fondly referred 
					to as CSS. The reason for using this is to simplify 
					the process of making web pages presentable. It allows 
					you to apply styles on web pages. More importantly, 
					it enables you to do this independently of the HTML 
					that makes up each web page.
</p>
</div>
</article>

<!-- JavaScript -->
<article>
<img src="https://images.unsplash.com/photo-1587620962725-abab7fe55159" alt="JavaScript">
<div class="content">
<h1>JavaScript</h1>
<p>JavaScript (JS) is the most popular lightweight, 
					interpreted compiled programming language. It can 
					be used for both Client-side as well as Server-side 
					developments. JavaScript also known as a scripting 
					language for web pages. This JavaScript Tutorial is 
					designed to help both beginners and experienced 
					professionals master the fundamentals of JavaScript 
					and unleash their creativity to build powerful web 
					applications. From basic syntax and data types to 
					advanced topics such as object-oriented programming 
					and DOM manipulation. 
</p>
</div>
</article>


</article>

</main>

<aside>
<h2>Blog Categories</h2>
<ul>
<li><a href="#">Beginner Tutorials</a></li>
<li><a href="#">Advanced Topics</a></li>
<li><a href="#">Web Development</a></li>
<li><a href="#">Backend Development</a></li>
<li><a href="#">Mobile App Development</a></li>
<li><a href="#">Database / SQL</a></li>
</ul>

<h2>Blog Navigation</h2>
<ul>
<li><a href="#">All Blogs</a></li>
<li><a href="#">Latest Posts</a></li>
<li><a href="#">Popular Posts</a></li>
<li><a href="#">Featured Posts</a></li>
</ul>

<h2>Programming Topics</h2>
<ul>
<li><a href="#">OOP Concepts</a></li>
<li><a href="#">Frameworks</a></li>
<li><a href="#">APIs</a></li>
<li><a href="#">Projects</a></li>
<li><a href="#">Interview Questions</a></li>
<li><a href="#">Tips & Tricks</a></li>
</ul>
<h2>Utility Section</h2>
<ul>
<li><a href="">Search Blog</a></li>
<li><a href="">Tags/Keywords</a></li>
<li><a href="">Resources</a></li>
<li><a href="">Download Notes</a></li>
</ul>
</aside>
</div>


<footer>
<p>© 2026 Language Hub. All rights reserved.</p>
</footer>

</body>
</html>
