<?php
// Cargar el autoloader de Composer para poder usar la librería de OpenAI
require __DIR__ . '/vendor/autoload.php';


// Función auxiliar para validar la longitud del texto
// Devuelve true si la longitud está entre $min y $max
function is_text($value, $min, $max)
{
    $len = strlen($value);
    return ($len >= $min && $len <= $max);
}

// Obtener la clave API desde las variables de entorno
$apiKey = getenv('OPENAI_API_KEY');

// Inicializar variables para evitar errores de "undefined variable"
$translation = '';
$message = '';
$errors = ['text' => '', 'lang' => ''];
$input = ['text' => '', 'lang' => ''];
$invalid = false;

// Comprobar si el formulario ha sido enviado (método POST)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Recoger los datos del formulario (o cadena vacía si no existen)
    $input['text'] = $_POST['text'] ?? '';
    $input['lang'] = $_POST['lang'] ?? '';

    // Validar los datos
    // El texto debe tener entre 1 y 500 caracteres
    $errors['text'] = is_text($input['text'], 1, 500) ? '' : 'Idatzi testu bat (1-500 karaktere)';
    // Debe haberse seleccionado un idioma
    $errors['lang'] = !empty($input['lang']) ? '' : 'Hautatu hizkuntza bat';


    // Comprobar si hay algún error en el array $errors
    $invalid = !empty(array_filter($errors));

    if ($invalid) {
        // Si hay errores, mostramos un mensaje general
        $message = 'Mesedez, zuzendu errorea:';
    } else {
        // Si no hay errores, intentamos conectar con la API
        try {
            // Cliente de OpenAI con nuestra clave
            $client = OpenAI::client($apiKey);

            // Llamada a la API (Chat Completion)
            $result = $client->chat()->create([
                'model' => 'gpt-4o',
                'messages' => [
                    // Mensaje para la IA: "Traduce a [idioma]: [texto]"
                    ['role' => 'user', 'content' => "Traduce a " . $input['lang'] . ": " . $input['text']] ,
                ],
            ]);

            // Extraer el contenido de la respuesta
            $translation = $result->choices[0]->message->content;
            $message = 'Datuak ondo daude'; // Mensaje de éxito
        } catch (Exception $e) {
            // Capturar errores de conexión o de la API
            $message = 'Errorea OpenAI-rekin: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Testuen itzultzailea</title>
    <style>
        
        h1 {
            font-size: 3em;
            font-weight: 800; /* Extra bold */
            margin-bottom: 20px;
            color: #000;
        }
        form {
            background-color: #efefef;
            border: 1px solid #666; /* Outer border if needed, usually table handles it */
            display: inline-block;
        }
        table {
            border-collapse: collapse;
            border: 2px solid #888; /* Border around the whole table */
            background-color: #efefef;
        }
        td {
            border: 2px solid #888; /* Grid lines */
            padding: 10px;
            vertical-align: middle;
        }
        /* Left column */
        td:first-child {
            width: 80px;
            text-align: center;
            font-weight: bold;
            font-size: 1.1em;
        }
        /* Right column */
        td:last-child {
            width: 300px;
            text-align: left;
            font-family: "Times New Roman", serif;
            font-size: 1.2em;
        }
        textarea {
            width: 95%;
            height: 60px;
            border: 1px solid #777;
            font-family: sans-serif;
            resize: none;
        }
        button {
            background-color: #e0e0e0;
            border: 1px solid #555;
            padding: 2px 10px;
            font-weight: bold;
            font-family: serif;
            cursor: pointer;
            border-radius: 3px;
        }
        button:hover {
            background-color: #d0d0d0;
        }
        .error-message {
            color: red;
            margin-bottom: 10px;
            font-family: sans-serif;
        }
        .success-res {
            margin-top: 20px;
            font-size: 1.2em;
            font-family: sans-serif;
        }
    </style>
</head>
<body>
    <h1>Testuen itzultzailea</h1>

    <!-- Validations displayed above or inside? User image doesn't show them, but we need them. -->
    <?php if ($message): ?>
        <div class="error-message">
            <strong><?php echo $message; ?></strong>
            <?php if ($invalid): ?>
                <ul style="list-style: none; padding: 0; margin: 5px 0;">
                    <?php foreach ($errors as $error): ?>
                        <?php if ($error): ?><li><?php echo $error; ?></li><?php endif; ?>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <table>
            <!-- Row 1 -->
            <tr>
                <td>Testua</td>
                <td>
                    <textarea name="text"><?php echo htmlspecialchars($input['text'] ?? ''); ?></textarea>
                </td>
            </tr>
            <!-- Row 2 -->
            <tr>
                <td>
                    <input type="radio" name="lang" value="Euskera" <?php echo (isset($input['lang']) && $input['lang'] == 'Euskera') ? 'checked' : ''; ?>>
                </td>
                <td>Euskera</td>
            </tr>
            <!-- Row 3 -->
            <tr>
                <td>
                    <input type="radio" name="lang" value="Castellano" <?php echo (isset($input['lang']) && $input['lang'] == 'Castellano') ? 'checked' : ''; ?>>
                </td>
                <td>Castellano</td>
            </tr>
            <!-- Row 4 -->
            <tr>
                <td>
                    <input type="radio" name="lang" value="Inglés" <?php echo (isset($input['lang']) && $input['lang'] == 'Inglés') ? 'checked' : ''; ?>>
                </td>
                <td>Inglés</td>
            </tr>
            <!-- Row 5 -->
            <tr>
                <td></td>
                <td>
                    <button type="submit">Itzuli</button>
                </td>
            </tr>
        </table>
    </form>

    <?php if ($translation): ?>
        <div class="success-res">
            <p><strong>Emaitza:</strong> <?php echo htmlspecialchars($translation); ?></p>
        </div>
    <?php endif; ?>
</body>
</html>