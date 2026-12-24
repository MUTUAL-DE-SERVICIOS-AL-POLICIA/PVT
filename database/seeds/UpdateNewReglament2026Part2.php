<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\ProcedureRequirement;

class UpdateNewReglament2026Part2 extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::beginTransaction();

        try {
            DB::statement('SELECT setval(\'procedure_requirements_id_seq\', (SELECT COALESCE(MAX(id), 0) FROM procedure_requirements))');
            DB::statement('SELECT setval(\'procedure_documents_id_seq\', (SELECT COALESCE(MAX(id), 0) FROM procedure_documents))');

            $modalities = DB::table('procedure_modalities')
                ->where('is_valid', true)
                ->pluck('modality_id', 'shortened');

            // CREACIÓN DE NUEVOS DOCUMENTOS
            $documentId1 = DB::table('procedure_documents')->insertGetId([
                'name' => 'Cédula de identidad del cónyuge.',
                'created_at' => now(),
                'updated_at' => now()
            ]);
            $documentId2 = DB::table('procedure_documents')->insertGetId([
                'name' => 'Cédula de Identidad del Garante dos.',
                'created_at' => now(),
                'updated_at' => now()
            ]);
            $documentId3 = DB::table('procedure_documents')->insertGetId([
                'name' => 'Cédula de Identidad del Garante uno.',
                'created_at' => now(),
                'updated_at' => now()
            ]);
            $documentId4 = DB::table('procedure_documents')->insertGetId([
                'name' => 'Cédula de Identidad del Garante.',
                'created_at' => now(),
                'updated_at' => now()
            ]);
            $documentId5 = DB::table('procedure_documents')->insertGetId([
                'name' => 'Cédula de identidad del Solicitante.',
                'created_at' => now(),
                'updated_at' => now()
            ]);
            $documentId6 = DB::table('procedure_documents')->insertGetId([
                'name' => 'Cédula de identidad.',
                'created_at' => now(),
                'updated_at' => now()
            ]);
            $documentId8 = DB::table('procedure_documents')->insertGetId([
                'name' => 'Certificado de Pensión de jubilación del solicitante.',
                'created_at' => now(),
                'updated_at' => now()
            ]);
            $documentId9 = DB::table('procedure_documents')->insertGetId([
                'name' => 'Última boleta de pago del garante dos cargada en la herramienta informática PVT.',
                'created_at' => now(),
                'updated_at' => now()
            ]);
            $documentId10 = DB::table('procedure_documents')->insertGetId([
                'name' => 'Respaldo médico.',
                'created_at' => now(),
                'updated_at' => now()
            ]);
            $documentId11 = DB::table('procedure_documents')->insertGetId([
                'name' => 'Certificado de Pensión de jubilación.',
                'created_at' => now(),
                'updated_at' => now()
            ]);
            $documentId12 = DB::table('procedure_documents')->insertGetId([
                'name' => 'Certificado de Pensión de jubilación del Garante.',
                'created_at' => now(),
                'updated_at' => now()
            ]);
            $documentId13 = DB::table('procedure_documents')->insertGetId([
                'name' => 'Certificado de Renta de jubilación del solicitante.',
                'created_at' => now(),
                'updated_at' => now()
            ]);
            $documentId14 = DB::table('procedure_documents')->insertGetId([
                'name' => 'Certificado de renta de jubilación del Garante.',
                'created_at' => now(),
                'updated_at' => now()
            ]);
            $documentId15 = DB::table('procedure_documents')->insertGetId([
                'name' => 'Certificado de no adeudo, emitido por la instancia correspondiente del solicitante.',
                'created_at' => now(),
                'updated_at' => now()
            ]);
            $documentId16 = DB::table('procedure_documents')->insertGetId([
                'name' => 'Certificado de Unión Libre.',
                'created_at' => now(),
                'updated_at' => now()
            ]);
            $documentId17 = DB::table('procedure_documents')->insertGetId([
                'name' => 'Copia Legalizada del Contrato de Préstamo Origen.',
                'created_at' => now(),
                'updated_at' => now()
            ]);
            $documentId18 = DB::table('procedure_documents')->insertGetId([
                'name' => 'Nota de Solicitud de Reprogramación.',
                'created_at' => now(),
                'updated_at' => now()
            ]);
            $documentId19 = DB::table('procedure_documents')->insertGetId([
                'name' => 'Última boleta de pago de renta del Garante.',
                'created_at' => now(),
                'updated_at' => now()
            ]);
            $documentId20 = DB::table('procedure_documents')->insertGetId([
                'name' => 'Última boleta de pensión de jubilación.',
                'created_at' => now(),
                'updated_at' => now()
            ]);
            $documentId21 = DB::table('procedure_documents')->insertGetId([
                'name' => 'Última boleta de renta de jubilación.',
                'created_at' => now(),
                'updated_at' => now()
            ]);

            // ACTUALIZACIÓN DE REQUERIMIENTOS SEGÚN NUEVO REGLAMENTO DE TODAS LAS MODALIDADES
            // Anticipo Sector Activo
            ProcedureRequirement::where('id', 1324)->delete();
            ProcedureRequirement::where('id', 2134)->delete();
            ProcedureRequirement::where('id', 1321)->delete();
            ProcedureRequirement::where('id', 1322)->delete();
            ProcedureRequirement::where('id', 1790)->delete();
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 32,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 32,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Anticipo en Disponibilidad
            ProcedureRequirement::where('id', 1332)->delete();
            ProcedureRequirement::where('id', 2136)->delete();
            ProcedureRequirement::where('id', 1328)->delete();
            ProcedureRequirement::where('id', 1329)->delete();
            ProcedureRequirement::where('id', 1793)->delete();
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 33,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 33,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Anticipo Sector Pasivo Gestora Pública
            ProcedureRequirement::where('id', 2138)->delete();
            ProcedureRequirement::where('id', 1985)->delete();
            ProcedureRequirement::where('id', 2142)->delete();
            ProcedureRequirement::where('id', 1986)->delete();
            ProcedureRequirement::where('id', 1991)->delete();
            ProcedureRequirement::where('id', 1992)->delete();
            ProcedureRequirement::where('id', 1996)->delete();
            ProcedureRequirement::where('id', 2145)->delete();
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 67,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 67,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 67,
                    'procedure_document_id' => $documentId20,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 67,
                    'procedure_document_id' => $documentId8,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 67,
                    'procedure_document_id' => $documentId4,
                    'number' => 3,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 67,
                    'procedure_document_id' => $documentId19,
                    'number' => 4,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 67,
                    'procedure_document_id' => $documentId14,
                    'number' => 4,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Anticipo Sector Pasivo SENASIR
            ProcedureRequirement::where('id', 2143)->delete();
            ProcedureRequirement::where('id', 1344)->delete();
            ProcedureRequirement::where('id', 1345)->delete();
            ProcedureRequirement::where('id', 1799)->delete();
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 35,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 35,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 35,
                    'procedure_document_id' => $documentId21,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 35,
                    'procedure_document_id' => 282,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Corto Plazo Sector Activo
            ProcedureRequirement::where('id', 1357)->delete();
            ProcedureRequirement::where('id', 2146)->delete();
            ProcedureRequirement::where('id', 1351)->delete();
            ProcedureRequirement::where('id', 1803)->delete();
            ProcedureRequirement::where('id', 1802)->delete();

            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 36,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 36,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Corto Plazo en Disponibilidad
            ProcedureRequirement::where('id', 1371)->delete();
            ProcedureRequirement::where('id', 2148)->delete();
            ProcedureRequirement::where('id', 1363)->delete();
            ProcedureRequirement::where('id', 1806)->delete();
            ProcedureRequirement::where('id', 1807)->delete();

            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 37,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 37,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Corto Plazo Sector Pasivo Gestora Pública
            ProcedureRequirement::where('id', 2152)->delete();
            ProcedureRequirement::where('id', 1997)->delete();
            ProcedureRequirement::where('id', 2153)->delete();
            ProcedureRequirement::where('id', 2004)->delete();
            ProcedureRequirement::where('id', 1999)->delete();
            ProcedureRequirement::where('id', 2005)->delete();
            ProcedureRequirement::where('id', 2000)->delete();
            ProcedureRequirement::where('id', 2154)->delete();

            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 68,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 68,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 68,
                    'procedure_document_id' => $documentId20,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 68,
                    'procedure_document_id' => $documentId8,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 68,
                    'procedure_document_id' => $documentId4,
                    'number' => 3,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 68,
                    'procedure_document_id' => $documentId19,
                    'number' => 4,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 68,
                    'procedure_document_id' => $documentId14,
                    'number' => 4,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Corto Plazo Sector Pasivo SENASIR
            ProcedureRequirement::where('id', 2156)->delete();
            ProcedureRequirement::where('id', 1388)->delete();
            ProcedureRequirement::where('id', 1814)->delete();
            ProcedureRequirement::where('id', 1815)->delete();

            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 39,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 39,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 39,
                    'procedure_document_id' => $documentId21,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 39,
                    'procedure_document_id' => 282,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Refinanciamiento de Préstamo a Corto Plazo Sector Activo
            ProcedureRequirement::where('id', 1404)->delete();
            ProcedureRequirement::where('id', 2158)->delete();
            ProcedureRequirement::where('id', 1398)->delete();
            ProcedureRequirement::where('id', 1818)->delete();
            ProcedureRequirement::where('id', 1819)->delete();
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 40,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 40,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Refinanciamiento de Préstamo a Corto Plazo en Disponibilidad
            ProcedureRequirement::where('id', 1897)->delete();
            ProcedureRequirement::where('id', 2160)->delete();
            ProcedureRequirement::where('id', 1900)->delete();
            ProcedureRequirement::where('id', 1902)->delete();
            ProcedureRequirement::where('id', 1901)->delete();
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 66,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 66,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Refinanciamiento de Préstamo a Corto Plazo sector Pasivo Gestora Pública
            ProcedureRequirement::where('id', 2162)->delete();
            ProcedureRequirement::where('id', 2009)->delete();
            ProcedureRequirement::where('id', 2015)->delete();
            ProcedureRequirement::where('id', 2165)->delete();
            ProcedureRequirement::where('id', 2010)->delete();
            ProcedureRequirement::where('id', 2011)->delete();
            ProcedureRequirement::where('id', 2017)->delete();
            ProcedureRequirement::where('id', 2166)->delete();
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 69,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 69,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 69,
                    'procedure_document_id' => $documentId20,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 69,
                    'procedure_document_id' => $documentId8,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 69,
                    'procedure_document_id' => $documentId4,
                    'number' => 3,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 69,
                    'procedure_document_id' => $documentId19,
                    'number' => 4,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 69,
                    'procedure_document_id' => $documentId14,
                    'number' => 4,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Refinanciamiento de Préstamo a Corto Plazo sector Pasivo SENASIR
            ProcedureRequirement::where('id', 2168)->delete();
            ProcedureRequirement::where('id', 1423)->delete();
            ProcedureRequirement::where('id', 1827)->delete();
            ProcedureRequirement::where('id', 1828)->delete();
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 42,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 42,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 42,
                    'procedure_document_id' => $documentId21,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 42,
                    'procedure_document_id' => 282,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Reprogramación Corto Plazo Sector Activo
            ProcedureRequirement::where('id', 2170)->delete();
            ProcedureRequirement::where('id', 2172)->delete();
            ProcedureRequirement::where('id', 2173)->delete();
            ProcedureRequirement::where('id', 2174)->delete();
            ProcedureRequirement::where('id', 2175)->delete();
            DB::table('procedure_requirements')->where('id', '2509')->update([
                'number' => 0,
            ]);
            DB::table('procedure_requirements')->where('id', '2176')->update([
                'number' => 2,
            ]);
            DB::table('procedure_requirements')->where('id', '2177')->update([
                'number' => 3,
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 73,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 73,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 73,
                    'procedure_document_id' => $documentId17,
                    'number' => 4,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 73,
                    'procedure_document_id' => $documentId18,
                    'number' => 5,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Reprogramación Corto Plazo en Disponibilidad
            ProcedureRequirement::where('id', 2178)->delete();
            ProcedureRequirement::where('id', 2180)->delete();
            ProcedureRequirement::where('id', 2181)->delete();
            ProcedureRequirement::where('id', 2182)->delete();
            ProcedureRequirement::where('id', 2183)->delete();
            DB::table('procedure_requirements')->where('id', '2510')->update([
                'number' => 0,
            ]);
            DB::table('procedure_requirements')->where('id', '2184')->update([
                'number' => 2,
            ]);
            DB::table('procedure_requirements')->where('id', '2185')->update([
                'number' => 3,
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 74,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 74,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 74,
                    'procedure_document_id' => $documentId17,
                    'number' => 4,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 74,
                    'procedure_document_id' => $documentId18,
                    'number' => 5,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Reprogramación Corto Plazo Sector Pasivo Gestora Pública
            ProcedureRequirement::where('id', 2189)->delete();
            ProcedureRequirement::where('id', 2190)->delete();
            ProcedureRequirement::where('id', 2191)->delete();
            ProcedureRequirement::where('id', 2192)->delete();
            ProcedureRequirement::where('id', 2193)->delete();
            ProcedureRequirement::where('id', 2194)->delete();
            ProcedureRequirement::where('id', 2195)->delete();
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 75,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 75,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 75,
                    'procedure_document_id' => $documentId20,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 75,
                    'procedure_document_id' => $documentId8,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 75,
                    'procedure_document_id' => $documentId4,
                    'number' => 3,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 75,
                    'procedure_document_id' => $documentId19,
                    'number' => 4,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 75,
                    'procedure_document_id' => $documentId14,
                    'number' => 4,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 75,
                    'procedure_document_id' => $documentId17,
                    'number' => 7,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 75,
                    'procedure_document_id' => $documentId18,
                    'number' => 8,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Reprogramación Corto Plazo Sector Pasivo SENASIR
            ProcedureRequirement::where('id', 2200)->delete();
            ProcedureRequirement::where('id', 2201)->delete();
            ProcedureRequirement::where('id', 2202)->delete();
            ProcedureRequirement::where('id', 2203)->delete();
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 76,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 76,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 76,
                    'procedure_document_id' => $documentId21,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 76,
                    'procedure_document_id' => 282,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 76,
                    'procedure_document_id' => $documentId17,
                    'number' => 5,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 76,
                    'procedure_document_id' => $documentId18,
                    'number' => 6,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Reprogramación del Refinanciamiento Corto Plazo Sector Activo
            ProcedureRequirement::where('id', 2206)->delete();
            ProcedureRequirement::where('id', 2208)->delete();
            ProcedureRequirement::where('id', 2209)->delete();
            ProcedureRequirement::where('id', 2210)->delete();
            ProcedureRequirement::where('id', 2211)->delete();
            DB::table('procedure_requirements')->where('id', '2511')->update([
                'number' => 0,
            ]);
            DB::table('procedure_requirements')->where('id', '2212')->update([
                'number' => 2,
            ]);
            DB::table('procedure_requirements')->where('id', '2213')->update([
                'number' => 3,
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 77,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 77,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 77,
                    'procedure_document_id' => $documentId17,
                    'number' => 4,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 77,
                    'procedure_document_id' => $documentId18,
                    'number' => 5,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Reprogramación del Refinanciamiento Corto Plazo en Disponibilidad
            ProcedureRequirement::where('id', 2214)->delete();
            ProcedureRequirement::where('id', 2216)->delete();
            ProcedureRequirement::where('id', 2217)->delete();
            ProcedureRequirement::where('id', 2218)->delete();
            ProcedureRequirement::where('id', 2219)->delete();
            DB::table('procedure_requirements')->where('id', '2512')->update([
                'number' => 0,
            ]);
            DB::table('procedure_requirements')->where('id', '2220')->update([
                'number' => 2,
            ]);
            DB::table('procedure_requirements')->where('id', '2221')->update([
                'number' => 3,
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 78,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 78,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 78,
                    'procedure_document_id' => $documentId17,
                    'number' => 4,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 78,
                    'procedure_document_id' => $documentId18,
                    'number' => 5,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Reprogramación del Refinanciamiento Corto Plazo Sector Pasivo Gestora Pública
            ProcedureRequirement::where('id', 2225)->delete();
            ProcedureRequirement::where('id', 2226)->delete();
            ProcedureRequirement::where('id', 2227)->delete();
            ProcedureRequirement::where('id', 2228)->delete();
            ProcedureRequirement::where('id', 2229)->delete();
            ProcedureRequirement::where('id', 2230)->delete();
            ProcedureRequirement::where('id', 2231)->delete();
            ProcedureRequirement::where('id', 3339)->delete();
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 79,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 79,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 79,
                    'procedure_document_id' => $documentId20,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 79,
                    'procedure_document_id' => $documentId8,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 79,
                    'procedure_document_id' => $documentId4,
                    'number' => 3,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 79,
                    'procedure_document_id' => $documentId19,
                    'number' => 4,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 79,
                    'procedure_document_id' => $documentId14,
                    'number' => 4,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 79,
                    'procedure_document_id' => $documentId17,
                    'number' => 7,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 79,
                    'procedure_document_id' => $documentId18,
                    'number' => 8,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Reprogramación del Refinanciamiento Corto Plazo Sector Pasivo SENASIR
            ProcedureRequirement::where('id', 2236)->delete();
            ProcedureRequirement::where('id', 2237)->delete();
            ProcedureRequirement::where('id', 2238)->delete();
            ProcedureRequirement::where('id', 2239)->delete();
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 80,
                    'procedure_document_id' => 419,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 80,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 80,
                    'procedure_document_id' => $documentId21,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 80,
                    'procedure_document_id' => 282,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 80,
                    'procedure_document_id' => $documentId17,
                    'number' => 5,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 80,
                    'procedure_document_id' => $documentId18,
                    'number' => 6,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
// REVISARRRRR
            // Largo Plazo con Garantía Personal Sector Activo con un Garante
            ProcedureRequirement::where('id', 2245)->delete();
            ProcedureRequirement::where('id', 2246)->delete();
            ProcedureRequirement::where('id', 2247)->delete();
            ProcedureRequirement::where('id', 2248)->delete();
            ProcedureRequirement::where('id', 2249)->delete();
            ProcedureRequirement::where('id', 2250)->delete();
            ProcedureRequirement::where('id', 2251)->delete();
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 81,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 81,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 81,
                    'procedure_document_id' => $documentId4,
                    'number' => 3,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Largo Plazo con Garantía Personal Sector Activo con dos Garantes
            ProcedureRequirement::where('id', 1433)->delete();
            ProcedureRequirement::where('id', 1434)->delete();
            ProcedureRequirement::where('id', 1436)->delete();
            ProcedureRequirement::where('id', 1437)->delete();
            ProcedureRequirement::where('id', 1439)->delete();
            ProcedureRequirement::where('id', 1440)->delete();
            ProcedureRequirement::where('id', 1444)->delete();
            ProcedureRequirement::where('id', 1831)->delete();
            ProcedureRequirement::where('id', 1832)->delete();
            ProcedureRequirement::where('id', 1833)->delete();
            ProcedureRequirement::where('id', 2255)->delete();
            ProcedureRequirement::where('id', 2256)->delete();
            ProcedureRequirement::where('id', 2259)->delete();
            ProcedureRequirement::where('id', 3349)->delete();
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 43,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 43,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 43,
                    'procedure_document_id' => $documentId3,
                    'number' => 3,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 43,
                    'procedure_document_id' => $documentId2,
                    'number' => 5,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 43,
                    'procedure_document_id' => $documentId9,
                    'number' => 6,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Largo Plazo con Garantía Personal en Disponibilidad con un Garante
            ProcedureRequirement::where('id', 2277)->delete();
            ProcedureRequirement::where('id', 2278)->delete();
            ProcedureRequirement::where('id', 2280)->delete();
            ProcedureRequirement::where('id', 2281)->delete();
            ProcedureRequirement::where('id', 2282)->delete();
            ProcedureRequirement::where('id', 2283)->delete();
            ProcedureRequirement::where('id', 2284)->delete();
            ProcedureRequirement::where('id', 2285)->delete();
            ProcedureRequirement::where('id', 2286)->delete();
            DB::table('procedure_requirements')->where('id', '2289')->update([
                'number' => 7,
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 97,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 97,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 97,
                    'procedure_document_id' => $documentId4,
                    'number' => 3,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Largo Plazo con Garantía Personal en Disponibilidad con dos Garantes
            ProcedureRequirement::where('id', 1851)->delete();
            ProcedureRequirement::where('id', 1855)->delete();
            ProcedureRequirement::where('id', 1856)->delete();
            ProcedureRequirement::where('id', 1857)->delete();
            ProcedureRequirement::where('id', 1858)->delete();
            ProcedureRequirement::where('id', 1859)->delete();
            ProcedureRequirement::where('id', 1860)->delete();
            ProcedureRequirement::where('id', 1861)->delete();
            ProcedureRequirement::where('id', 1862)->delete();
            ProcedureRequirement::where('id', 1863)->delete();
            ProcedureRequirement::where('id', 2290)->delete();
            ProcedureRequirement::where('id', 2291)->delete();
            ProcedureRequirement::where('id', 2294)->delete();
            ProcedureRequirement::where('id', 3345)->delete();
            DB::table('procedure_requirements')->where('id', '2295')->update([
                'number' => 9,
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 65,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 65,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 65,
                    'procedure_document_id' => $documentId3,
                    'number' => 3,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 65,
                    'procedure_document_id' => $documentId2,
                    'number' => 5,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 65,
                    'procedure_document_id' => $documentId9,
                    'number' => 6,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Largo Plazo con Garantía Personal Sector Pasivo Gestora Pública
            ProcedureRequirement::where('id', 2021)->delete();
            ProcedureRequirement::where('id', 2022)->delete();
            ProcedureRequirement::where('id', 2023)->delete();
            ProcedureRequirement::where('id', 2024)->delete();
            ProcedureRequirement::where('id', 2029)->delete();
            ProcedureRequirement::where('id', 2265)->delete();
            ProcedureRequirement::where('id', 2268)->delete();
            ProcedureRequirement::where('id', 2269)->delete();
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 70,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 70,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 70,
                    'procedure_document_id' => $documentId20,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 70,
                    'procedure_document_id' => $documentId8,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 70,
                    'procedure_document_id' => $documentId4,
                    'number' => 3,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 70,
                    'procedure_document_id' => $documentId19,
                    'number' => 4,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 70,
                    'procedure_document_id' => $documentId14,
                    'number' => 4,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Largo Plazo con Garantía Personal Sector Pasivo SENASIR
            ProcedureRequirement::where('id', 1464)->delete();
            ProcedureRequirement::where('id', 1465)->delete();
            ProcedureRequirement::where('id', 1467)->delete();
            ProcedureRequirement::where('id', 1468)->delete();
            ProcedureRequirement::where('id', 1871)->delete();
            ProcedureRequirement::where('id', 1872)->delete();
            ProcedureRequirement::where('id', 2271)->delete();
            ProcedureRequirement::where('id', 2274)->delete();
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 45,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 45,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 45,
                    'procedure_document_id' => $documentId21,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 45,
                    'procedure_document_id' => $documentId13,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 45,
                    'procedure_document_id' => $documentId4,
                    'number' => 3,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 45,
                    'procedure_document_id' => $documentId19,
                    'number' => 4,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 45,
                    'procedure_document_id' => $documentId14,
                    'number' => 4,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Refinanciamiento Largo Plazo con Garantía Personal Sector Activo con un Garante
            ProcedureRequirement::where('id', 2296)->delete();
            ProcedureRequirement::where('id', 2298)->delete();
            ProcedureRequirement::where('id', 2300)->delete();
            ProcedureRequirement::where('id', 2301)->delete();
            ProcedureRequirement::where('id', 2302)->delete();
            ProcedureRequirement::where('id', 2303)->delete();
            ProcedureRequirement::where('id', 2304)->delete();
            ProcedureRequirement::where('id', 2305)->delete();
            ProcedureRequirement::where('id', 2306)->delete();
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 82,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 82,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 82,
                    'procedure_document_id' => $documentId4,
                    'number' => 3,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Refinanciamiento Largo Plazo con Garantía Personal Sector Activo con dos Garantes
            ProcedureRequirement::where('id', 1491)->delete();
            ProcedureRequirement::where('id', 1492)->delete();
            ProcedureRequirement::where('id', 1494)->delete();
            ProcedureRequirement::where('id', 1495)->delete();
            ProcedureRequirement::where('id', 1497)->delete();
            ProcedureRequirement::where('id', 1498)->delete();
            ProcedureRequirement::where('id', 1502)->delete();
            ProcedureRequirement::where('id', 1503)->delete();
            ProcedureRequirement::where('id', 1879)->delete();
            ProcedureRequirement::where('id', 1880)->delete();
            ProcedureRequirement::where('id', 1881)->delete();
            ProcedureRequirement::where('id', 2310)->delete();
            ProcedureRequirement::where('id', 2311)->delete();
            ProcedureRequirement::where('id', 2312)->delete();
            ProcedureRequirement::where('id', 2313)->delete();
            ProcedureRequirement::where('id', 2314)->delete();
            ProcedureRequirement::where('id', 3355)->delete();
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 47,
                    'procedure_document_id' => $documentId15,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 47,
                    'procedure_document_id' => 421,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 47,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 47,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 47,
                    'procedure_document_id' => $documentId3,
                    'number' => 3,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 47,
                    'procedure_document_id' => $documentId2,
                    'number' => 5,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 47,
                    'procedure_document_id' => $documentId9,
                    'number' => 6,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Refinanciamiento Largo Plazo con Garantía Personal en Disponibilidad con un Garante
            $refinanciamientoLarDis1GModalityId = $modalities->get('REF-LAR-DIS-1G');
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoLarDis1GModalityId,
                    'procedure_document_id' => 276,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoLarDis1GModalityId,
                    'procedure_document_id' => 419,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoLarDis1GModalityId,
                    'procedure_document_id' => 277,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoLarDis1GModalityId,
                    'procedure_document_id' => 421,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoLarDis1GModalityId,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoLarDis1GModalityId,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoLarDis1GModalityId,
                    'procedure_document_id' => 430,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoLarDis1GModalityId,
                    'procedure_document_id' => $documentId4,
                    'number' => 3,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoLarDis1GModalityId,
                    'procedure_document_id' => 450,
                    'number' => 4,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoLarDis1GModalityId,
                    'procedure_document_id' => 272,
                    'number' => 5,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoLarDis1GModalityId,
                    'procedure_document_id' => 367,
                    'number' => 6,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoLarDis1GModalityId,
                    'procedure_document_id' => 418,
                    'number' => 7,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Refinanciamiento Largo Plazo con Garantía Personal en Disponibilidad con dos Garantes
            $refinanciamientoLarDis2GModalityId = $modalities->get('REF-LAR-DIS-2G');
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoLarDis2GModalityId,
                    'procedure_document_id' => 277,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoLarDis2GModalityId,
                    'procedure_document_id' => 428,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoLarDis2GModalityId,
                    'procedure_document_id' => 429,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoLarDis2GModalityId,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoLarDis2GModalityId,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoLarDis2GModalityId,
                    'procedure_document_id' => 430,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoLarDis2GModalityId,
                    'procedure_document_id' => $documentId3,
                    'number' => 3,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoLarDis2GModalityId,
                    'procedure_document_id' => 451,
                    'number' => 4,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoLarDis2GModalityId,
                    'procedure_document_id' => $documentId2,
                    'number' => 5,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoLarDis2GModalityId,
                    'procedure_document_id' => $documentId9,
                    'number' => 6,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoLarDis2GModalityId,
                    'procedure_document_id' => 272,
                    'number' => 7,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoLarDis2GModalityId,
                    'procedure_document_id' => 367,
                    'number' => 8,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoLarDis2GModalityId,
                    'procedure_document_id' => 418,
                    'number' => 9,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Refinanciamiento de Préstamo a Largo Plazo Sector Pasivo Gestora Pública
            ProcedureRequirement::where('id', 2033)->delete();
            ProcedureRequirement::where('id', 2034)->delete();
            ProcedureRequirement::where('id', 2035)->delete();
            ProcedureRequirement::where('id', 2036)->delete();
            ProcedureRequirement::where('id', 2041)->delete();
            ProcedureRequirement::where('id', 2320)->delete();
            ProcedureRequirement::where('id', 2324)->delete();
            ProcedureRequirement::where('id', 2325)->delete();
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 71,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 71,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 71,
                    'procedure_document_id' => $documentId20,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 71,
                    'procedure_document_id' => $documentId8,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 71,
                    'procedure_document_id' => $documentId4,
                    'number' => 3,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 71,
                    'procedure_document_id' => $documentId19,
                    'number' => 4,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 71,
                    'procedure_document_id' => $documentId14,
                    'number' => 4,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Refinanciamiento de Préstamo a Largo Plazo Sector Pasivo SENASIR
            ProcedureRequirement::where('id', 1522)->delete();
            ProcedureRequirement::where('id', 1523)->delete();
            ProcedureRequirement::where('id', 1525)->delete();
            ProcedureRequirement::where('id', 1526)->delete();
            ProcedureRequirement::where('id', 1888)->delete();
            ProcedureRequirement::where('id', 1889)->delete();
            ProcedureRequirement::where('id', 2326)->delete();
            ProcedureRequirement::where('id', 2330)->delete();
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 49,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 49,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 49,
                    'procedure_document_id' => $documentId21,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 49,
                    'procedure_document_id' => $documentId13,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 49,
                    'procedure_document_id' => $documentId4,
                    'number' => 3,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 49,
                    'procedure_document_id' => $documentId19,
                    'number' => 4,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 49,
                    'procedure_document_id' => $documentId14,
                    'number' => 4,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Refinanciamiento de Préstamo a Largo Plazo con Pago Oportuno
            ProcedureRequirement::where('id', 1534)->delete();
            ProcedureRequirement::where('id', 1535)->delete();
            ProcedureRequirement::where('id', 1537)->delete();
            ProcedureRequirement::where('id', 1538)->delete();
            ProcedureRequirement::where('id', 1892)->delete();
            ProcedureRequirement::where('id', 1893)->delete();
            ProcedureRequirement::where('id', 2316)->delete();
            DB::table('procedure_requirements')->where('id', '2319')->update([
                'number' => 7,
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 50,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 50,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 50,
                    'procedure_document_id' => $documentId4,
                    'number' => 3,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Reprogramación Largo Plazo con Garantía Personal Para el Sector Activo con un Garante
            ProcedureRequirement::where('id', 2331)->delete();
            ProcedureRequirement::where('id', 2333)->delete();
            ProcedureRequirement::where('id', 2334)->delete();
            ProcedureRequirement::where('id', 2336)->delete();
            ProcedureRequirement::where('id', 2337)->delete();
            ProcedureRequirement::where('id', 2338)->delete();
            ProcedureRequirement::where('id', 2339)->delete();
            ProcedureRequirement::where('id', 2340)->delete();
            ProcedureRequirement::where('id', 2341)->delete();
            DB::table('procedure_requirements')->where('id', '2342')->update([
                'number' => 4,
            ]);
            DB::table('procedure_requirements')->where('id', '2343')->update([
                'number' => 5,
            ]);
            DB::table('procedure_requirements')->where('id', '2521')->update([
                'number' => 0,
            ]);
            DB::table('procedure_requirements')->where('id', '3371')->update([
                'number' => 3,
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 83,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 83,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 83,
                    'procedure_document_id' => $documentId4,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 83,
                    'procedure_document_id' => $documentId17,
                    'number' => 6,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 83,
                    'procedure_document_id' => $documentId18,
                    'number' => 7,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Reprogramación Largo Plazo con Garantía Personal Para el Sector Activo con dos Garantes
            ProcedureRequirement::where('id', 2344)->delete();
            ProcedureRequirement::where('id', 2346)->delete();
            ProcedureRequirement::where('id', 2347)->delete();
            ProcedureRequirement::where('id', 2348)->delete();
            ProcedureRequirement::where('id', 2351)->delete();
            ProcedureRequirement::where('id', 2352)->delete();
            ProcedureRequirement::where('id', 2353)->delete();
            ProcedureRequirement::where('id', 2354)->delete();
            ProcedureRequirement::where('id', 2355)->delete();
            ProcedureRequirement::where('id', 2356)->delete();
            ProcedureRequirement::where('id', 2357)->delete();
            ProcedureRequirement::where('id', 2358)->delete();
            ProcedureRequirement::where('id', 2359)->delete();
            ProcedureRequirement::where('id', 3361)->delete();
            DB::table('procedure_requirements')->where('id', '2360')->update([
                'number' => 6,
            ]);
            DB::table('procedure_requirements')->where('id', '2361')->update([
                'number' => 7,
            ]);
            DB::table('procedure_requirements')->where('id', '3360')->update([
                'number' => 0,
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 84,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 84,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 84,
                    'procedure_document_id' => $documentId3,
                    'number' => 3,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 84,
                    'procedure_document_id' => $documentId2,
                    'number' => 4,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 84,
                    'procedure_document_id' => $documentId9,
                    'number' => 5,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 84,
                    'procedure_document_id' => $documentId17,
                    'number' => 8,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 84,
                    'procedure_document_id' => $documentId18,
                    'number' => 9,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Reprogramación Largo Plazo con Garantía Personal en Disponibilidad con un Garante
            $reprogramacionLarDis1GModalityId = $modalities->get('REP-LAR-DIS-1G');
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionLarDis1GModalityId,
                    'procedure_document_id' => 276,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionLarDis1GModalityId,
                    'procedure_document_id' => 419,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionLarDis1GModalityId,
                    'procedure_document_id' => 277,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionLarDis1GModalityId,
                    'procedure_document_id' => 421,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionLarDis1GModalityId,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionLarDis1GModalityId,
                    'procedure_document_id' => 430,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionLarDis1GModalityId,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionLarDis1GModalityId,
                    'procedure_document_id' => $documentId4,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionLarDis1GModalityId,
                    'procedure_document_id' => 450,
                    'number' => 3,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionLarDis1GModalityId,
                    'procedure_document_id' => 367,
                    'number' => 4,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionLarDis1GModalityId,
                    'procedure_document_id' => 418,
                    'number' => 5,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionLarDis1GModalityId,
                    'procedure_document_id' => $documentId17,
                    'number' => 6,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionLarDis1GModalityId,
                    'procedure_document_id' => $documentId18,
                    'number' => 7,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Reprogramación Largo Plazo con Garantía Personal en Disponibilidad con dos Garantes
            $reprogramacionLarDis2GModalityId = $modalities->get('REP-LAR-DIS-2G');
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionLarDis2GModalityId,
                    'procedure_document_id' => 277,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionLarDis2GModalityId,
                    'procedure_document_id' => 428,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionLarDis2GModalityId,
                    'procedure_document_id' => 429,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionLarDis2GModalityId,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionLarDis2GModalityId,
                    'procedure_document_id' => 430,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionLarDis2GModalityId,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionLarDis2GModalityId,
                    'procedure_document_id' => $documentId3,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionLarDis2GModalityId,
                    'procedure_document_id' => 451,
                    'number' => 3,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionLarDis2GModalityId,
                    'procedure_document_id' => $documentId2,
                    'number' => 4,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionLarDis2GModalityId,
                    'procedure_document_id' => $documentId9,
                    'number' => 5,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionLarDis2GModalityId,
                    'procedure_document_id' => 367,
                    'number' => 6,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionLarDis2GModalityId,
                    'procedure_document_id' => 418,
                    'number' => 7,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionLarDis2GModalityId,
                    'procedure_document_id' => $documentId17,
                    'number' => 8,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionLarDis2GModalityId,
                    'procedure_document_id' => $documentId18,
                    'number' => 9,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Reprogramación Largo Plazo con Garantía Personal Sector Pasivo Gestora Pública
            ProcedureRequirement::where('id', 2376)->delete();
            ProcedureRequirement::where('id', 2379)->delete();
            ProcedureRequirement::where('id', 2380)->delete();
            ProcedureRequirement::where('id', 2381)->delete();
            ProcedureRequirement::where('id', 2382)->delete();
            ProcedureRequirement::where('id', 2383)->delete();
            ProcedureRequirement::where('id', 2384)->delete();
            ProcedureRequirement::where('id', 2385)->delete();
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 86,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 86,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 86,
                    'procedure_document_id' => $documentId20,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 86,
                    'procedure_document_id' => $documentId8,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 86,
                    'procedure_document_id' => $documentId4,
                    'number' => 3,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 86,
                    'procedure_document_id' => $documentId19,
                    'number' => 4,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 86,
                    'procedure_document_id' => $documentId14,
                    'number' => 4,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 86,
                    'procedure_document_id' => $documentId17,
                    'number' => 7,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 86,
                    'procedure_document_id' => $documentId18,
                    'number' => 8,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Reprogramación Largo Plazo con Garantía Personal Sector Pasivo SENASIR
            ProcedureRequirement::where('id', 2389)->delete();
            ProcedureRequirement::where('id', 2392)->delete();
            ProcedureRequirement::where('id', 2393)->delete();
            ProcedureRequirement::where('id', 2394)->delete();
            ProcedureRequirement::where('id', 2395)->delete();
            ProcedureRequirement::where('id', 2396)->delete();
            ProcedureRequirement::where('id', 2397)->delete();
            ProcedureRequirement::where('id', 2398)->delete();
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 87,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 87,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 87,
                    'procedure_document_id' => $documentId21,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 87,
                    'procedure_document_id' => $documentId13,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 87,
                    'procedure_document_id' => $documentId4,
                    'number' => 3,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 87,
                    'procedure_document_id' => $documentId19,
                    'number' => 4,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 87,
                    'procedure_document_id' => $documentId14,
                    'number' => 4,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 87,
                    'procedure_document_id' => $documentId17,
                    'number' => 7,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 87,
                    'procedure_document_id' => $documentId18,
                    'number' => 8,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Reprogramación del Refinanciamiento Largo Plazo con Garantía Personal Para el Sector Activo con un Garante
            ProcedureRequirement::where('id', 2401)->delete();
            ProcedureRequirement::where('id', 2403)->delete();
            ProcedureRequirement::where('id', 2404)->delete();
            ProcedureRequirement::where('id', 2406)->delete();
            ProcedureRequirement::where('id', 2407)->delete();
            ProcedureRequirement::where('id', 2408)->delete();
            ProcedureRequirement::where('id', 2409)->delete();
            ProcedureRequirement::where('id', 2410)->delete();
            ProcedureRequirement::where('id', 2411)->delete();
            DB::table('procedure_requirements')->where('id', '2412')->update([
                'number' => 4,
            ]);
            DB::table('procedure_requirements')->where('id', '2413')->update([
                'number' => 5,
            ]);
            DB::table('procedure_requirements')->where('id', '2524')->update([
                'number' => 0,
            ]);
            DB::table('procedure_requirements')->where('id', '3372')->update([
                'number' => 3,
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 88,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 88,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 88,
                    'procedure_document_id' => $documentId4,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 88,
                    'procedure_document_id' => $documentId17,
                    'number' => 6,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 88,
                    'procedure_document_id' => $documentId18,
                    'number' => 7,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Reprogramación del Refinanciamiento Largo Plazo con Garantía Personal Para el Sector Activo con dos Garantes
            ProcedureRequirement::where('id', 2414)->delete();
            ProcedureRequirement::where('id', 2416)->delete();
            ProcedureRequirement::where('id', 2417)->delete();
            ProcedureRequirement::where('id', 2418)->delete();
            ProcedureRequirement::where('id', 2421)->delete();
            ProcedureRequirement::where('id', 2422)->delete();
            ProcedureRequirement::where('id', 2423)->delete();
            ProcedureRequirement::where('id', 2424)->delete();
            ProcedureRequirement::where('id', 2425)->delete();
            ProcedureRequirement::where('id', 2426)->delete();
            ProcedureRequirement::where('id', 2427)->delete();
            ProcedureRequirement::where('id', 2428)->delete();
            ProcedureRequirement::where('id', 2429)->delete();
            ProcedureRequirement::where('id', 3367)->delete();
            DB::table('procedure_requirements')->where('id', '2430')->update([
                'number' => 6,
            ]);
            DB::table('procedure_requirements')->where('id', '2431')->update([
                'number' => 7,
            ]);
            DB::table('procedure_requirements')->where('id', '2525')->update([
                'number' => 0,
            ]);
            DB::table('procedure_requirements')->where('id', '3366')->update([
                'number' => 3,
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 89,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 89,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 89,
                    'procedure_document_id' => $documentId3,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 89,
                    'procedure_document_id' => $documentId2,
                    'number' => 4,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 89,
                    'procedure_document_id' => $documentId9,
                    'number' => 5,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 89,
                    'procedure_document_id' => $documentId17,
                    'number' => 8,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 89,
                    'procedure_document_id' => $documentId18,
                    'number' => 9,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Reprogramación del Refinanciamiento Largo Plazo con Garantía Personal en Disponibilidad con un Garante
            $repRefLarDis1GModalityId = $modalities->get('REP-REF-LAR-DIS-1G');
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $repRefLarDis1GModalityId,
                    'procedure_document_id' => 276,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $repRefLarDis1GModalityId,
                    'procedure_document_id' => 419,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $repRefLarDis1GModalityId,
                    'procedure_document_id' => 277,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $repRefLarDis1GModalityId,
                    'procedure_document_id' => 421,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $repRefLarDis1GModalityId,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $repRefLarDis1GModalityId,
                    'procedure_document_id' => 430,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $repRefLarDis1GModalityId,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $repRefLarDis1GModalityId,
                    'procedure_document_id' => $documentId4,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $repRefLarDis1GModalityId,
                    'procedure_document_id' => 450,
                    'number' => 3,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $repRefLarDis1GModalityId,
                    'procedure_document_id' => 367,
                    'number' => 4,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $repRefLarDis1GModalityId,
                    'procedure_document_id' => 418,
                    'number' => 5,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $repRefLarDis1GModalityId,
                    'procedure_document_id' => $documentId17,
                    'number' => 6,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $repRefLarDis1GModalityId,
                    'procedure_document_id' => $documentId18,
                    'number' => 7,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Reprogramación del Refinanciamiento Largo Plazo con Garantía Personal en Disponibilidad con dos Garantes
            $repRefLarDis2GModalityId = $modalities->get('REP-REF-LAR-DIS-2G');
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $repRefLarDis2GModalityId,
                    'procedure_document_id' => 277,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $repRefLarDis2GModalityId,
                    'procedure_document_id' => 428,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $repRefLarDis2GModalityId,
                    'procedure_document_id' => 429,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $repRefLarDis2GModalityId,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $repRefLarDis2GModalityId,
                    'procedure_document_id' => 430,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $repRefLarDis2GModalityId,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $repRefLarDis2GModalityId,
                    'procedure_document_id' => $documentId3,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $repRefLarDis2GModalityId,
                    'procedure_document_id' => 451,
                    'number' => 3,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $repRefLarDis2GModalityId,
                    'procedure_document_id' => $documentId2,
                    'number' => 4,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $repRefLarDis2GModalityId,
                    'procedure_document_id' => $documentId9,
                    'number' => 5,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $repRefLarDis2GModalityId,
                    'procedure_document_id' => 367,
                    'number' => 6,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $repRefLarDis2GModalityId,
                    'procedure_document_id' => 418,
                    'number' => 7,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $repRefLarDis2GModalityId,
                    'procedure_document_id' => $documentId17,
                    'number' => 8,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $repRefLarDis2GModalityId,
                    'procedure_document_id' => $documentId18,
                    'number' => 9,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Reprogramación del Refinanciamiento Largo Plazo con Garantía Personal Sector Pasivo Gestora Pública
            ProcedureRequirement::where('id', 2446)->delete();
            ProcedureRequirement::where('id', 2449)->delete();
            ProcedureRequirement::where('id', 2450)->delete();
            ProcedureRequirement::where('id', 2451)->delete();
            ProcedureRequirement::where('id', 2452)->delete();
            ProcedureRequirement::where('id', 2453)->delete();
            ProcedureRequirement::where('id', 2454)->delete();
            ProcedureRequirement::where('id', 2455)->delete();
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 91,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 91,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 91,
                    'procedure_document_id' => $documentId20,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 91,
                    'procedure_document_id' => $documentId11,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 91,
                    'procedure_document_id' => $documentId4,
                    'number' => 3,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 91,
                    'procedure_document_id' => $documentId19,
                    'number' => 4,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 91,
                    'procedure_document_id' => $documentId14,
                    'number' => 4,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 91,
                    'procedure_document_id' => $documentId17,
                    'number' => 7,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 91,
                    'procedure_document_id' => $documentId18,
                    'number' => 8,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Reprogramación del Refinanciamiento Largo Plazo con Garantía Personal Sector Pasivo SENASIR
            ProcedureRequirement::where('id', 2459)->delete();
            ProcedureRequirement::where('id', 2462)->delete();
            ProcedureRequirement::where('id', 2463)->delete();
            ProcedureRequirement::where('id', 2464)->delete();
            ProcedureRequirement::where('id', 2465)->delete();
            ProcedureRequirement::where('id', 2466)->delete();
            ProcedureRequirement::where('id', 2467)->delete();
            ProcedureRequirement::where('id', 2468)->delete();
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 92,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 92,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 92,
                    'procedure_document_id' => $documentId21,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 92,
                    'procedure_document_id' => 282,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 92,
                    'procedure_document_id' => $documentId4,
                    'number' => 3,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 92,
                    'procedure_document_id' => $documentId19,
                    'number' => 4,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 92,
                    'procedure_document_id' => $documentId14,
                    'number' => 4,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 92,
                    'procedure_document_id' => $documentId17,
                    'number' => 7,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 92,
                    'procedure_document_id' => $documentId18,
                    'number' => 8,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Reprogramación del Refinanciamiento de Préstamo a Largo Plazo con Pago Oportuno
            ProcedureRequirement::where('id', 2434)->delete();
            ProcedureRequirement::where('id', 2437)->delete();
            ProcedureRequirement::where('id', 2438)->delete();
            ProcedureRequirement::where('id', 2439)->delete();
            ProcedureRequirement::where('id', 2440)->delete();
            ProcedureRequirement::where('id', 2441)->delete();
            ProcedureRequirement::where('id', 2442)->delete();
            DB::table('procedure_requirements')->where('id', '2443')->update([
                'number' => 4,
            ]);
            DB::table('procedure_requirements')->where('id', '2444')->update([
                'number' => 5,
            ]);
            DB::table('procedure_requirements')->where('id', '2526')->update([
                'number' => 0,
            ]);
            DB::table('procedure_requirements')->where('id', '3368')->update([
                'number' => 3,
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 90,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 90,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 90,
                    'procedure_document_id' => $documentId4,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 90,
                    'procedure_document_id' => $documentId17,
                    'number' => 6,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 90,
                    'procedure_document_id' => $documentId18,
                    'number' => 7,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Sector Activo con Garantía del Beneficio del Fondo de Retiro Policial Solidario Menor
            ProcedureRequirement::where('id', 2471)->delete();
            ProcedureRequirement::where('id', 2473)->delete();
            ProcedureRequirement::where('id', 2474)->delete();
            ProcedureRequirement::where('id', 2475)->delete();
            ProcedureRequirement::where('id', 2476)->delete();
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 93,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 93,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Sector Activo con Garantía del Beneficio del Fondo de Retiro Policial Solidario Mayor
            ProcedureRequirement::where('id', 2480)->delete();
            ProcedureRequirement::where('id', 2482)->delete();
            ProcedureRequirement::where('id', 2483)->delete();
            ProcedureRequirement::where('id', 2484)->delete();
            ProcedureRequirement::where('id', 2485)->delete();
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 94,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 94,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Refinanciamiento para el Sector Activo con Garantía del Beneficio del Fondo de Retiro Policial Solidario Menor
            $refinanciamientoFondoMenorModalityId = $modalities->get('REF-FON-MEN');
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoFondoMenorModalityId,
                    'procedure_document_id' => 277,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoFondoMenorModalityId,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoFondoMenorModalityId,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoFondoMenorModalityId,
                    'procedure_document_id' => 430,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoFondoMenorModalityId,
                    'procedure_document_id' => 272,
                    'number' => 3,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoFondoMenorModalityId,
                    'procedure_document_id' => 367,
                    'number' => 4,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoFondoMenorModalityId,
                    'procedure_document_id' => 418,
                    'number' => 5,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Refinanciamiento para el Sector Activo con Garantía del Beneficio del Fondo de Retiro Policial Solidario Mayor
            $refinanciamientoFondoMayorModalityId = $modalities->get('REF-FON-MAY');
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoFondoMayorModalityId,
                    'procedure_document_id' => 277,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoFondoMayorModalityId,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoFondoMayorModalityId,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoFondoMayorModalityId,
                    'procedure_document_id' => 430,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoFondoMayorModalityId,
                    'procedure_document_id' => 272,
                    'number' => 3,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoFondoMayorModalityId,
                    'procedure_document_id' => 367,
                    'number' => 4,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoFondoMayorModalityId,
                    'procedure_document_id' => 418,
                    'number' => 5,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Estacional para el Sector Pasivo de la Policía Boliviana con Cónyuge
            ProcedureRequirement::where('id', 2489)->delete();
            ProcedureRequirement::where('id', 2491)->delete();
            ProcedureRequirement::where('id', 2492)->delete();
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 95,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 95,
                    'procedure_document_id' => $documentId16,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 95,
                    'procedure_document_id' => $documentId6,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 95,
                    'procedure_document_id' => $documentId1,
                    'number' => 3,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Estacional para el Sector Pasivo de la Policía Boliviana
            ProcedureRequirement::where('id', 2497)->delete();
            ProcedureRequirement::where('id', 2498)->delete();
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 96,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => 96,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Refinanciamiento de Préstamo Estacional para el Sector Pasivo de la Policía Boliviana con Cónyuge
            $refinanciamientoEstacionalModalityId = $modalities->get('REF-EST-PAS-CON');
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoEstacionalModalityId,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoEstacionalModalityId,
                    'procedure_document_id' => 423,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoEstacionalModalityId,
                    'procedure_document_id' => $documentId16,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoEstacionalModalityId,
                    'procedure_document_id' => $documentId6,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoEstacionalModalityId,
                    'procedure_document_id' => $documentId1,
                    'number' => 3,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoEstacionalModalityId,
                    'procedure_document_id' => 272,
                    'number' => 4,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoEstacionalModalityId,
                    'procedure_document_id' => 367,
                    'number' => 5,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoEstacionalModalityId,
                    'procedure_document_id' => 424,
                    'number' => 6,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoEstacionalModalityId,
                    'procedure_document_id' => 418,
                    'number' => 7,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Mi Primer Préstamo con Garantía Personal Sector Activo
            $miPrimerPrestamoModalityId = $modalities->get('PRI-ACT');
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $miPrimerPrestamoModalityId,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $miPrimerPrestamoModalityId,
                    'procedure_document_id' => $documentId15,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $miPrimerPrestamoModalityId,
                    'procedure_document_id' => 421,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $miPrimerPrestamoModalityId,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $miPrimerPrestamoModalityId,
                    'procedure_document_id' => 430,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $miPrimerPrestamoModalityId,
                    'procedure_document_id' => $documentId4,
                    'number' => 3,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $miPrimerPrestamoModalityId,
                    'procedure_document_id' => 450,
                    'number' => 4,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $miPrimerPrestamoModalityId,
                    'procedure_document_id' => 272,
                    'number' => 5,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $miPrimerPrestamoModalityId,
                    'procedure_document_id' => 367,
                    'number' => 6,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $miPrimerPrestamoModalityId,
                    'procedure_document_id' => 418,
                    'number' => 7,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Reprogramación de Mi Primer Préstamo con Garantía Personal Sector Activo
            $reprogramacionMiPrimerModalityId = $modalities->get('REP-PRI-ACT');
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionMiPrimerModalityId,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionMiPrimerModalityId,
                    'procedure_document_id' => $documentId15,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionMiPrimerModalityId,
                    'procedure_document_id' => 421,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionMiPrimerModalityId,
                    'procedure_document_id' => 430,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionMiPrimerModalityId,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionMiPrimerModalityId,
                    'procedure_document_id' => $documentId4,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionMiPrimerModalityId,
                    'procedure_document_id' => 450,
                    'number' => 3,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionMiPrimerModalityId,
                    'procedure_document_id' => 367,
                    'number' => 4,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionMiPrimerModalityId,
                    'procedure_document_id' => 418,
                    'number' => 5,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionMiPrimerModalityId,
                    'procedure_document_id' => $documentId17,
                    'number' => 6,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionMiPrimerModalityId,
                    'procedure_document_id' => $documentId18,
                    'number' => 7,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Préstamo Fidelidad para el Sector Activo
            $prestamoFidelidadModalityId = $modalities->get('FID-ACT');
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $prestamoFidelidadModalityId,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $prestamoFidelidadModalityId,
                    'procedure_document_id' => $documentId15,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $prestamoFidelidadModalityId,
                    'procedure_document_id' => 421,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $prestamoFidelidadModalityId,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $prestamoFidelidadModalityId,
                    'procedure_document_id' => 430,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $prestamoFidelidadModalityId,
                    'procedure_document_id' => $documentId4,
                    'number' => 3,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $prestamoFidelidadModalityId,
                    'procedure_document_id' => 450,
                    'number' => 4,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $prestamoFidelidadModalityId,
                    'procedure_document_id' => 272,
                    'number' => 5,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $prestamoFidelidadModalityId,
                    'procedure_document_id' => 367,
                    'number' => 6,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $prestamoFidelidadModalityId,
                    'procedure_document_id' => 418,
                    'number' => 7,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Refinanciamiento Préstamo Fidelidad para el Sector Activo
            $refinanciamientoFidelidadModalityId = $modalities->get('REF-FID-ACT');
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoFidelidadModalityId,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoFidelidadModalityId,
                    'procedure_document_id' => $documentId15,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoFidelidadModalityId,
                    'procedure_document_id' => 421,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoFidelidadModalityId,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoFidelidadModalityId,
                    'procedure_document_id' => 430,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoFidelidadModalityId,
                    'procedure_document_id' => $documentId4,
                    'number' => 3,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoFidelidadModalityId,
                    'procedure_document_id' => 450,
                    'number' => 4,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoFidelidadModalityId,
                    'procedure_document_id' => 272,
                    'number' => 5,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoFidelidadModalityId,
                    'procedure_document_id' => 367,
                    'number' => 6,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $refinanciamientoFidelidadModalityId,
                    'procedure_document_id' => 418,
                    'number' => 7,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Reprogramación de Préstamo Fidelidad para el Sector Activo
            $reprogramacionFidelidadModalityId = $modalities->get('REP-FID-ACT');
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionFidelidadModalityId,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionFidelidadModalityId,
                    'procedure_document_id' => $documentId15,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionFidelidadModalityId,
                    'procedure_document_id' => 421,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionFidelidadModalityId,
                    'procedure_document_id' => 430,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionFidelidadModalityId,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionFidelidadModalityId,
                    'procedure_document_id' => $documentId4,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionFidelidadModalityId,
                    'procedure_document_id' => 450,
                    'number' => 3,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionFidelidadModalityId,
                    'procedure_document_id' => 367,
                    'number' => 4,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionFidelidadModalityId,
                    'procedure_document_id' => 418,
                    'number' => 5,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionFidelidadModalityId,
                    'procedure_document_id' => $documentId17,
                    'number' => 6,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionFidelidadModalityId,
                    'procedure_document_id' => $documentId18,
                    'number' => 7,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Reprogramación del Refinanciamiento de Préstamo Fidelidad para el Sector Activo
            $reprogramacionRefFidelidadModalityId = $modalities->get('REP-REF-FID-ACT');
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionRefFidelidadModalityId,
                    'procedure_document_id' => $documentId10,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionRefFidelidadModalityId,
                    'procedure_document_id' => $documentId15,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionRefFidelidadModalityId,
                    'procedure_document_id' => 421,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionRefFidelidadModalityId,
                    'procedure_document_id' => 430,
                    'number' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionRefFidelidadModalityId,
                    'procedure_document_id' => $documentId6,
                    'number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionRefFidelidadModalityId,
                    'procedure_document_id' => $documentId4,
                    'number' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionRefFidelidadModalityId,
                    'procedure_document_id' => 450,
                    'number' => 3,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionRefFidelidadModalityId,
                    'procedure_document_id' => 367,
                    'number' => 5,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionRefFidelidadModalityId,
                    'procedure_document_id' => 418,
                    'number' => 6,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionRefFidelidadModalityId,
                    'procedure_document_id' => $documentId17,
                    'number' => 7,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
            DB::table('procedure_requirements')->insert([
                [
                    'procedure_modality_id' => $reprogramacionRefFidelidadModalityId,
                    'procedure_document_id' => $documentId18,
                    'number' => 8,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            DB::commit();
        } catch (\Exception $e) {
            // Revertir todas las operaciones en caso de error
            DB::rollBack();
            dd($e->getMessage());
        }
    }
}
//php artisan db:seed --class=UpdateNewReglament2026Part2