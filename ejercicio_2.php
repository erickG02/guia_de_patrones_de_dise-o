<?php
interface ArchivoModerno{
    public function abrir(): string;
}

class DocumentoModerno implements ArchivoModerno{
    private string $nombreDeArchivo;

    public function __construct(string $nombreDeArchivo){
        $this->nombreDeArchivo = $nombreDeArchivo;
    }

    public function abrir(): string{
        return "Abriendo... Archivo en Windows 10: {$this->nombreDeArchivo}";
    }
}

class DocumentoAntiguo{
    private string $nombreDeArchivo;

    public function __construct(string $nombreDeArchivo){
        $this->nombreDeArchivo = $nombreDeArchivo;
    }

    //Metodo incompatible con windows 10
    public function abrirDocumentoWindows(): string{
        return "Archivo {$this->nombreDeArchivo} abriendo desde windows 7.";
    }
}
class DocumentoAdapter implements ArchivoModerno{
    private DocumentoAntiguo $antiguoDoc;

    public function __construct(DocumentoAntiguo $antiguoDoc){
        $this->antiguoDoc = $antiguoDoc;
    }
    public function abrir(): string{
        return "Adaptado " . $this->antiguoDoc->abrirDocumentoWindows();
    }
}

function prueba(){
    $moderno = new DocumentoModerno("informe2025.docx");
    echo $moderno->abrir() . "\n";

    $antiguo = new DocumentoAntiguo("presentacion2010.ppt");
    $adapted = new DocumentoAdapter($antiguo);
    echo $adapted->abrir() . "\n";
}

prueba();