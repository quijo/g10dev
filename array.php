<?php 
// Array and foreach loop

// $articles = [
//     "PHP Basic",
//     "Laravel Guide",
//     "Javascript Tips",
//     "HTML Fundamentals"
// ];

// key value paires
$articles = [
    [
    "title" => "PHP Basic",
    "content" => "Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since 1966, when designers at Letraset and James Mosley, the librarian at St Bride Printing Library in London, took a 1914 Cicero translation and scrambled it to make dummy text for Letraset's Body Type sheets. It has survived not only many decades, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised thanks to these sheets and more recently with desktop publishing software like Aldus PageMaker and Microsoft Word including versions of Lorem Ipsum",
    "author" => "John Quiachon",
    "datePublished" => "July 6, 2026"
    ],
    [
    "title" => "Javascript",
    "content" => "Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since 1966, when designers at Letraset and James Mosley, the librarian at St Bride Printing Library in London, took a 1914 Cicero translation and scrambled it to make dummy text for Letraset's Body Type sheets. It has survived not only many decades, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised thanks to these sheets and more recently with desktop publishing software like Aldus PageMaker and Microsoft Word including versions of Lorem Ipsum",
    "author" => "John Quiachon",
    "datePublished" => "July 6, 2026"
    ],
    [
    "title" => "CSS",
    "content" => "Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since 1966, when designers at Letraset and James Mosley, the librarian at St Bride Printing Library in London, took a 1914 Cicero translation and scrambled it to make dummy text for Letraset's Body Type sheets. It has survived not only many decades, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised thanks to these sheets and more recently with desktop publishing software like Aldus PageMaker and Microsoft Word including versions of Lorem Ipsum",
    "author" => "John Quiachon",
    "datePublished" => "July 6, 2026"
    ],
    [
    "title" => "React",
    "content" => "Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since 1966, when designers at Letraset and James Mosley, the librarian at St Bride Printing Library in London, took a 1914 Cicero translation and scrambled it to make dummy text for Letraset's Body Type sheets. It has survived not only many decades, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised thanks to these sheets and more recently with desktop publishing software like Aldus PageMaker and Microsoft Word including versions of Lorem Ipsum",
    "author" => "John Quiachon",
    "datePublished" => "July 6, 2026"
    ],
    [
    "title" => "Fontawesome",
    "content" => "Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since 1966, when designers at Letraset and James Mosley, the librarian at St Bride Printing Library in London, took a 1914 Cicero translation and scrambled it to make dummy text for Letraset's Body Type sheets. It has survived not only many decades, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised thanks to these sheets and more recently with desktop publishing software like Aldus PageMaker and Microsoft Word including versions of Lorem Ipsum",
    "author" => "John Quiachon",
    "datePublished" => "July 6, 2026"
    ],   
];

// foreach($articles as $article){
//     echo $article . "<br/>";
// }

// echo $articles['title'];
// echo '<br/>';

// echo $articles['author'];
// echo '<br/>';

// echo $articles['datePublished'];
// echo '<br/>';

foreach($articles as $article){
    echo "<h1>" . $article['title'] . "</h1>";
    echo "<p>"  .$article['content'] . "</p>";
    echo "<strong>" .$article['author'] . "</strong> <br/>";
    echo "<strong>" . $article['datePublished'] . "</strong>";
}



