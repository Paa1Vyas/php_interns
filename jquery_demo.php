<html>
    <head>
        <title>JQUERY DEMO</title>
         <script src='http://ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js'>
        </script>

    </head>
    
    <body>
        <button id="btn1">Click Me!!!</button>
        <p id="name">Paavan</p>
        <p class="dept">Dept: Computer Science</p>

        <script>

            // function btnclick(){
            //     alert("Button Clicked");
            // // }
            // const btnt = document.getElementById("btn1");
            $(document).ready(function(){
                $("#btn1").click(function(){
                    alert("Button Clicked");
                });
                $("#btn1").dblclick(function(){
                    alert("Button Double Clicked");
                });
                $("#name").dblclick(function(){
                    alert("Name Double Clicked");
                    
                })
                $(".dept").click(function(){
                    alert("Department Clicked");
                });
                
            }
        )
            
        </script>

    </body>
</html>
