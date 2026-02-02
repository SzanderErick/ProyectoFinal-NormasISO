<?php

namespace Database\Seeders;

use App\Models\DocumentoNormativo;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class DocumentoNormativoSeeder extends Seeder
{
    public function run(): void
    {
        $path = storage_path('app/public/documentos');
        if (! File::exists($path)) {
            File::makeDirectory($path, 0755, true);
        }

        $this->crearPDFsEjemplo();

        $documentos = [
            [
                'nombre' => 'ISO 9001:2015',
                'codigo' => 'ISO-9001-2015',
                'version' => '2015',
                'categoria' => 'Calidad',
                'descripcion' => 'Sistema de Gestión de Calidad. Requisitos para cualquier organización que desee demostrar su capacidad para proporcionar productos y servicios que cumplan los requisitos del cliente.',
                'precio' => 150.00,
                'archivo_pdf' => 'documentos/ISO-9001-2015.pdf',
                'activo' => true,
            ],
            [
                'nombre' => 'ISO 27001:2022',
                'codigo' => 'ISO-27001-2022',
                'version' => '2022',
                'categoria' => 'Seguridad',
                'descripcion' => 'Gestión de Seguridad de la Información. Especifica requisitos para establecer, implementar, mantener y mejorar un sistema de gestión de seguridad de la información.',
                'precio' => 200.00,
                'archivo_pdf' => 'documentos/ISO-27001-2022.pdf',
                'activo' => true,
            ],
            [
                'nombre' => 'ISO 14001:2015',
                'codigo' => 'ISO-14001-2015',
                'version' => '2015',
                'categoria' => 'Ambiente',
                'descripcion' => 'Sistema de Gestión Ambiental. Ayuda a las organizaciones a mejorar su desempeño ambiental mediante el uso eficiente de recursos y la reducción de residuos.',
                'precio' => 175.00,
                'archivo_pdf' => 'documentos/ISO-14001-2015.pdf',
                'activo' => true,
            ],
            [
                'nombre' => 'ISO 45001:2018',
                'codigo' => 'ISO-45001-2018',
                'version' => '2018',
                'categoria' => 'Salud y Seguridad',
                'descripcion' => 'Sistema de Gestión de Seguridad y Salud en el Trabajo. Proporciona un marco para gestionar los riesgos y oportunidades de SST.',
                'precio' => 180.00,
                'archivo_pdf' => 'documentos/ISO-45001-2018.pdf',
                'activo' => true,
            ],
            [
                'nombre' => 'ISO 22000:2018',
                'codigo' => 'ISO-22000-2018',
                'version' => '2018',
                'categoria' => 'Alimentaria',
                'descripcion' => 'Sistema de Gestión de Inocuidad de los Alimentos. Combina elementos clave reconocidos para garantizar la inocuidad alimentaria.',
                'precio' => 165.00,
                'archivo_pdf' => 'documentos/ISO-22000-2018.pdf',
                'activo' => true,
            ],
            [
                'nombre' => 'ISO 31000:2018',
                'codigo' => 'ISO-31000-2018',
                'version' => '2018',
                'categoria' => 'Riesgos',
                'descripcion' => 'Gestión de Riesgos. Proporciona principios, marco y proceso para gestionar el riesgo en cualquier organización.',
                'precio' => 140.00,
                'archivo_pdf' => 'documentos/ISO-31000-2018.pdf',
                'activo' => true,
            ],
            [
                'nombre' => 'ISO 20000-1:2018',
                'codigo' => 'ISO-20000-2018',
                'version' => '2018',
                'categoria' => 'TI',
                'descripcion' => 'Gestión de Servicios de TI. Especifica requisitos para que un proveedor de servicios planifique, establezca, implemente y mejore un SMS.',
                'precio' => 190.00,
                'archivo_pdf' => 'documentos/ISO-20000-2018.pdf',
                'activo' => true,
            ],
            [
                'nombre' => 'ISO 50001:2018',
                'codigo' => 'ISO-50001-2018',
                'version' => '2018',
                'categoria' => 'Energía',
                'descripcion' => 'Sistema de Gestión de Energía. Ayuda a las organizaciones a mejorar su desempeño energético mediante el uso eficiente de la energía.',
                'precio' => 155.00,
                'archivo_pdf' => 'documentos/ISO-50001-2018.pdf',
                'activo' => true,
            ],
        ];

        foreach ($documentos as $doc) {
            DocumentoNormativo::firstOrCreate(
                ['codigo' => $doc['codigo']],
                $doc
            );
        }
    }

    private function crearPDFsEjemplo()
    {
        $documentos = [
            'ISO-9001-2015.pdf',
            'ISO-27001-2022.pdf',
            'ISO-14001-2015.pdf',
            'ISO-45001-2018.pdf',
            'ISO-22000-2018.pdf',
            'ISO-31000-2018.pdf',
            'ISO-20000-2018.pdf',
            'ISO-50001-2018.pdf',
        ];

        foreach ($documentos as $filename) {
            $filepath = storage_path('app/public/documentos/'.$filename);

            if (! file_exists($filepath)) {
                $html = $this->generarContenidoPDF($filename);

                $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadHTML($html);
                $pdf->save($filepath);
            }
        }
    }

    private function generarContenidoPDF($filename)
    {
        $nombre = str_replace('.pdf', '', $filename);

        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='utf-8'>
            <style>
                body { font-family: Arial, sans-serif; padding: 40px; }
                h1 { color: #333; border-bottom: 3px solid #667eea; padding-bottom: 10px; }
                h2 { color: #667eea; margin-top: 30px; }
                p { line-height: 1.8; text-align: justify; }
                .header { text-align: center; margin-bottom: 40px; }
                .footer { position: fixed; bottom: 20px; text-align: center; width: 100%; color: #999; font-size: 12px; }
            </style>
        </head>
        <body>
            <div class='header'>
                <h1>NORMA {$nombre}</h1>
                <p><strong>Sistema de Gestión - Documento Normativo Internacional</strong></p>
            </div>

            <h2>1. Objeto y Campo de Aplicación</h2>
            <p>Esta norma internacional especifica los requisitos para un sistema de gestión cuando una organización necesita demostrar su capacidad para proporcionar de forma coherente productos y servicios que satisfagan los requisitos del cliente y los legales y reglamentarios aplicables.</p>

            <h2>2. Referencias Normativas</h2>
            <p>Los documentos de referencia siguientes son indispensables para la aplicación de este documento. Para las referencias con fecha, sólo se aplica la edición citada. Para las referencias sin fecha se aplica la última edición del documento de referencia.</p>

            <h2>3. Términos y Definiciones</h2>
            <p>Para los fines de este documento, se aplican los términos y definiciones incluidos en las normativas internacionales relacionadas con sistemas de gestión.</p>

            <h2>4. Contexto de la Organización</h2>
            <p>La organización debe determinar las cuestiones externas e internas que son pertinentes para su propósito y dirección estratégica, y que afectan a su capacidad para lograr los resultados previstos de su sistema de gestión.</p>

            <h2>5. Liderazgo</h2>
            <p>La alta dirección debe demostrar liderazgo y compromiso con respecto al sistema de gestión asegurándose de que se establezcan la política y los objetivos, y que éstos sean compatibles con el contexto y la dirección estratégica de la organización.</p>

            <h2>6. Planificación</h2>
            <p>Al planificar el sistema de gestión, la organización debe considerar las cuestiones referidas en el apartado 4.1 y los requisitos referidos en el apartado 4.2, y determinar los riesgos y oportunidades que es necesario abordar.</p>

            <h2>7. Soporte</h2>
            <p>La organización debe determinar y proporcionar los recursos necesarios para el establecimiento, implementación, mantenimiento y mejora continua del sistema de gestión.</p>

            <h2>8. Operación</h2>
            <p>La organización debe planificar, implementar y controlar los procesos necesarios para cumplir los requisitos para la provisión de productos y servicios, y para implementar las acciones determinadas.</p>

            <h2>9. Evaluación del Desempeño</h2>
            <p>La organización debe evaluar el desempeño y la eficacia del sistema de gestión mediante el seguimiento, la medición, el análisis y la evaluación.</p>

            <h2>10. Mejora</h2>
            <p>La organización debe determinar y seleccionar las oportunidades de mejora e implementar cualquier acción necesaria para cumplir los requisitos del cliente y aumentar la satisfacción del cliente.</p>

            <div class='footer'>
                <p>Documento generado por NormasISO Digital | {$nombre} | Todos los derechos reservados</p>
            </div>
        </body>
        </html>
        ";
    }
}
