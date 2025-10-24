<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    
</head>
    <body>
        <div class="container">
            <h2>Calculo de IMC</h2>
            <p>IMC é a sigla para Índice de Massa Corpórea, parâmetro adotado pela Organização Mundial de Saúde para calcular o peso ideal de cada pessoa.
                O índice é calculado da seguinte maneira: divide-se o peso do paciente pela sua altura elevada ao quadrado. Diz-se que o indivíduo tem peso normal quando o resultado do IMC está entre 18,5 e 24,9.
                Quer descobrir seu IMC? Insira seu peso e sua altura nos campos abaixo e compare com os índices da tabela. Importante: siga os exemplos e use pontos como separadores.</p>
        
        <form action="" method="post">
            <label>Peso:</label>
            <input type="number" name="peso" step="0.1" placeholder="Peso em kg"><br><br>
            <label>Altura:</label>
            <input type="number" name="altura" step="0.1" placeholder="Altura em metros"><br><br>
            <input type="number" name="test" step="0.1" placeholder="Peso em kg"><br><br>

            <input type="submit" value="Calcular Média">
        </form>
        <img id="tabela" src="imc.png" alt="tabela imc">
        </div>
        <?php

            $peso=$_POST["peso"]?? null;
            $altura=$_POST["altura"]?? null;
            $imc=$_POST["test"]??null;


            if ($imc>="40"){
                echo"Obesidade grau 3";
            } elseif ($imc<="39,9"){
                echo "Obesidade grau 2";
            } elseif ($imc<= "34.9"){
                echo "Obesidade grau 1";
            } elseif ($imc<= "29,9"){
                echo "Levemente acima do peso";
            } elseif ($imc<= "24,9"){
                echo "Peso ideal";
            } else {
                echo "Abaixo do peso";
            }


        ?>
    </body>
</html>









