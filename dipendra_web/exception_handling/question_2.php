<?php
    function divide(int $a, int $b)
    {
        if($b==0){
            throw new Exception("We cannot divide by a number by 0", 101);
        }
        return $a/$b;
    }
        try{
            $res = divide(10,0);
            echo $res;
        }
        catch(Exception $ex){
            // echo $ex->getMessage();
            // echo $ex->getCode();
            // echo $ex->getLine();
            echo $ex->getFile();


        }
        finally{
            echo "<br>Code exceuted completed";
        }
    


?>