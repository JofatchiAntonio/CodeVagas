<?php

return [
    /*
     * Tempo de vida das URLs assinadas usadas para descarregar documentos.
     */
    'cv_ttl_minutes' => (int) env('CV_URL_TTL_MINUTES', 10),

    /*
     * Domínios externos autorizados para materiais de aprendizagem.
     * Lista vazia = apenas ficheiros locais privados.
     */
    'material_url_hosts' => array_values(array_filter(array_map('trim', explode(',', (string) env('MATERIAL_URL_HOSTS', ''))))),

    /*
     * Atributos que nunca entram nas recomendações nem na pontuação de
     * compatibilidade. Job::explainMatch() e SkillRecommendationService usam
     * apenas competências declaradas, palavras-chave da vaga e preferências
     * explícitas; o texto livre do CV não é lido para pontuar.
     */
    'protected_attributes' => [
        'name', 'email', 'photo', 'age', 'birth_date', 'gender', 'nationality',
        'marital_status', 'religion', 'disability', 'address', 'postcode',
        'resume_text', 'resume_path', 'ip_address', 'user_agent',
    ],

    /*
     * Moderação nunca aprova anúncios automaticamente.
     */
    'moderation' => [
        'auto_approve' => false,
        'new_jobs_status' => 'pending',
    ],
];
