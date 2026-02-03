<html>
    <body>
    <style>   
    table {
  font-family: arial, sans-serif;
  border-collapse: collapse;
}
    td, th {
  border: 1px solid #dddddd;
  text-align: left;
  padding: 8px;
}
</style> 
        <?php 
        $title="PHP is interesting";
        $g1="5";
        $g2="4";
        $g3="5";
        echo "<h3>Hello world! My name is Aurelija!</h3>";
        echo "<h4>$title</h4>";
        ?>
        
        <table>
  <tr>
    <th>S.n</th>
    <th>Name</th>
    <th>Grade</th>
  </tr>
  <tr>
    <td>1</td>
    <td>John</td>
    <td><?php echo $g1 ?></td>
  </tr>
   <tr>
    <td>2</td>
    <td>Alice</td>
    <td><?php echo $g2 ?></td>
  </tr>
   <tr>
    <td>3</td>
    <td>Bob</td>
    <td><?php echo $g3 ?></td>
  </tr>
    </body>
</html>