<script setup lang="ts">
    import { Head, useForm } from '@inertiajs/vue3';
    import { NButton, NCheckbox } from 'naive-ui';
    import GuestLayout from '@/Layouts/GuestLayout.vue';
    import { ref } from 'vue';

    const language = ref<'de' | 'en'>('de');

    const form = useForm({
        gdpr_accepted_at: false,
    });

    const accept = () => {
        form.post(route('gdpr.store'));
    };
</script>

<template>
    <Head title="GDPR" />
    <GuestLayout>
        <div class="flex items-center justify-center">
            <div class="flex flex-col gap-y-6">
                <h1 class="text-2xl font-bold">
                    Einwilligungserklärung zur Datenverarbeitung auf der FireDos Insight Plattform
                </h1>
                <div class="text-sm -mr-6 pr-4 text-gray-500 prose max-h-[300px] overflow-y-auto max-w-none">
                    <strong>Sehr geehrte FireDos Partnerin, sehr geehrter FireDos Partner,</strong><br /><br />
                    Wir freuen uns, Sie auf der FireDos Insight Plattform begrüßen zu dürfen. Mit dieser Plattform
                    wollen wir die Kommunikation zwischen uns und zwischen unseren Partnern erleichtern, verbessern und
                    sicherer machen.<br /><br />

                    Wir erwarten, dass alle Daten, Mitteilungen und Kommentare, die Sie auf dieser Seite hochladen, im
                    Einklang mit den FireDos Werten, dem Verhaltenskodex und unserer Unternehmenspolitik sind. Bei
                    Verstößen behalten wir uns vor Passagen oder komplette Mitteilungen oder Dateien zu löschen und Sie
                    gegebenenfalls vom weiteren Gebrauch der Seite auszuschließen.<br /><br />

                    <strong
                        >Bevor Sie diese Plattform nutzen können, bitten wir Sie, die folgende Einwilligungserklärung
                        sorgfältig zu lesen und ihr zuzustimmen.</strong
                    >

                    <ol class="list-decimal list-inside mt-4 pl-0">
                        <li class="pl-0">
                            <strong>Zweck der Datenverarbeitung</strong><br />
                            Wir verarbeiten Ihre personenbezogenen Daten, um Ihnen Zugang zu unserer FireDos Insight
                            Plattform zu gewähren und dessen Funktionen (Dashboard, Pinboard, Shop, Forum, Trade Shows,
                            Data Storage, Chat) bereitzustellen. Dies dient dem Informations- und Erfahrungsaustausch
                            und der Verbesserung unserer Zusammenarbeit und unserer Kommunikation sowie der
                            Kommunikation zwischen unseren Partnern.
                        </li>
                        <li class="pl-0">
                            <strong>Art der verarbeiteten Daten</strong><br />
                            Wir verarbeiten folgende Kategorien personenbezogener Daten:
                            <ul class="list-disc list-inside">
                                <li>Kontaktinformationen (z. Z. Name, E-Mail-Adresse, Telefonnummer, Position)</li>
                                <li>Unternehmensinformationen (z. B. Firmenname, Firmenadresse)</li>
                                <li>Nutzungsdaten (Login-Zeiten, Aktivitäten im System)</li>
                                <li>
                                    Von Ihnen bereitgestellte Inhalte (Forenbeiträge, Chatnachrichten,
                                    Pinboard-Einträge, Messe-Einträge, Dateien)
                                </li>
                                <li>IP-Adresse</li>
                            </ul>
                        </li>
                        <li class="pl-0">
                            <strong>Sichtbarkeit Ihrer Daten</strong><br />
                            Bitte beachten Sie, dass bestimmte persönliche Daten für andere Nutzer des Systems sichtbar
                            sein werden:
                            <ul class="list-disc list-inside">
                                <li>
                                    Ihr Name und Ihre E-Mail-Adresse werden in Verbindung mit Ihren Beiträgen im Forum
                                    angezeigt.
                                </li>
                                <li>
                                    Inhalte, die Sie im Forum, Chat, Messen, Datenablage oder Pinboard teilen, sind für
                                    andere Systemnutzer sichtbar.
                                </li>
                                <li>
                                    Ihr Profil mit grundlegenden Informationen kann von Administratoren unseres
                                    Unternehmens eingesehen werden.
                                </li>
                            </ul>
                        </li>
                        <li class="pl-0">
                            <strong>Rechtsgrundlage</strong><br />
                            Die Verarbeitung Ihrer Daten erfolgt auf Grundlage Ihrer Einwilligung gemäß Art. 6 Abs. 1
                            lit. a DSGVO.
                        </li>
                        <li class="pl-0">
                            <strong>Empfänger der Daten</strong><br />
                            Ihre Daten werden innerhalb unseres Unternehmens nur an die Abteilungen und Personen
                            weitergegeben, die diese zum Umgang und zur Pflege dieser Plattform und zur Erfüllung
                            unserer vertraglichen und gesetzlichen Pflichten benötigen. Wie in Abschnitt 3 beschrieben,
                            sind einige Ihrer Daten für andere Systemnutzer sichtbar.<br />
                            Eine Weitergabe an Dritte erfolgt nicht.
                        </li>
                        <li class="pl-0">
                            <strong>Speicherdauer</strong><br />
                            Wir speichern Ihre Daten in unserem ERP-System im Rahmen unserer gesetzlichen
                            Aufbewahrungsfristen.<br />
                            Inhalte, die Sie im Forum, Chat, Messen, Datenablage oder Pinboard eingestellt und geteilt
                            haben, sind bis zum Löschen für andere Systemnutzer sichtbar.
                        </li>
                        <li class="pl-0">
                            <strong>Ihre Rechte</strong><br />
                            Sie haben das Recht auf Auskunft, Berichtigung und Löschung Ihrer von FireDos gespeicherten
                            personenbezogenen Daten. Zudem haben Sie ein Widerspruchsrecht gegen die Verarbeitung sowie
                            ein Recht auf Datenübertragbarkeit.<br />
                            Inhalte, die Sie im Forum, Chat, Messen, Datenablage oder Pinboard eingestellt und geteilt
                            haben, sind weiterhin für andere Systemnutzer sichtbar, außer Sie löschen diese.
                        </li>
                        <li class="pl-0">
                            <strong>Widerruf der Einwilligung</strong><br />
                            Sie können Ihre Einwilligung jederzeit mit Wirkung für die Zukunft widerrufen. Bitte
                            beachten Sie, dass ein Widerruf die Rechtmäßigkeit der bis zum Widerruf erfolgten
                            Verarbeitung nicht berührt. Im Falle eines Widerrufs können wir Ihnen den Zugang zu dieser
                            Plattform nicht mehr gewähren.
                        </li>
                        <li class="pl-0">
                            <strong>Verantwortliche Stelle und Kontakt</strong><br />
                            FireDos GmbH<br />
                            Auf der Kaulbahn 6<br />
                            61200 Wölfersheim<br />
                            Deutschland<br />
                            Kontaktdaten für die Insight Plattform:
                            <a href="mailto:marketingteam@firedos.de">marketingteam@firedos.de</a><br /><br />
                            Bei Fragen zum Datenschutz wenden Sie sich bitte an:
                            <a href="mailto:datenschutz@firedos.de">datenschutz@firedos.de</a>
                        </li>
                    </ol>
                </div>
                <n-checkbox v-model:checked="form.gdpr_accepted_at">I have read and accept the GDPR</n-checkbox>
                <NButton
                    type="primary"
                    :loading="form.processing"
                    :disabled="form.processing || !form.gdpr_accepted_at"
                    @click="accept"
                    >Submit</NButton
                >
            </div>
        </div>
    </GuestLayout>
</template>
