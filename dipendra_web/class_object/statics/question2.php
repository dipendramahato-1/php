<!-- Create a class TemperatureConverter with only two statics methods:
celsiusToFahrenheit($celsius)
fahrenheitToCelsius

c->F: (9/5*C) +32;

f->: (5/9)* (f-32);
 -->


 <?php
    class TemperatureConverter
    {
        public static function celsiusToFahrenheit($celsius)
        {
            $Fahrenheit = (9/5 * $celsius)+32;
            echo "Celsius is $celsius<br>";
            echo "So, Fahrenheit is $Fahrenheit<br>";
        }

        public static function fahrenheitToCelsius($fahrenheit)
        {
            $celsius = 5/9 * ($fahrenheit-32);
            echo "Celsius is $fahrenheit <br>";
            echo "So, Fahrenheit is $celsius";
        }
    }

    TemperatureConverter::celsiusToFahrenheit(1);
    TemperatureConverter::fahrenheitToCelsius(33.8);

 ?>