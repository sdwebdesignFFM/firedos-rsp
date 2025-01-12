<script setup lang="ts">
    import { Head, useForm } from '@inertiajs/vue3';
    import { NButton, NCheckbox, NRadioGroup, NRadio } from 'naive-ui';
    import GuestLayout from '@/Layouts/GuestLayout.vue';
    import { ref } from 'vue';

    const language = ref<'de' | 'en'>('de');

    const form = useForm({
        gdpr_accepted_at: false,
        gdpr_visible_to_other_users: false,
        gdpr_chats_and_messages: false,
    });

    const accept = () => {
        form.post(route('gdpr.store'));
    };

    const translations = {
        de: {
            title: 'Einwilligungserklärung zur Datenverarbeitung auf der FireDos Insight Plattform',
            content: `<strong>Sehr geehrte FireDos Partnerin, sehr geehrter FireDos Partner,</strong><br /><br />
                    Wir freuen uns, Sie auf der FireDos Insight Plattform begrüßen zu dürfen. Mit dieser Plattform wollen wir die Kommunikation zwischen uns und zwischen unseren Partnern erleichtern, verbessern und sicherer machen.<br /><br />

                    Wir erwarten, dass alle Daten, Mitteilungen und Kommentare, die Sie auf dieser Seite hochladen, im Einklang mit den FireDos Werten, dem Verhaltenskodex und unserer Unternehmenspolitik sind. Bei Verstößen behalten wir uns vor Passagen oder komplette Mitteilungen oder Dateien zu löschen und Sie gegebenenfalls vom weiteren Gebrauch der Seite auszuschließen.<br /><br />

                    <strong>Bevor Sie diese Plattform nutzen können, bitten wir Sie, die folgende Einwilligungserklärung sorgfältig zu lesen und ihr zuzustimmen.</strong>

                    <ol class="list-decimal list-inside mt-4 pl-0">
                        <li class="pl-0">
                            <strong>Zweck der Datenverarbeitung</strong><br />
                            Wir verarbeiten Ihre personenbezogenen Daten, um Ihnen Zugang zu unserer FireDos Insight Plattform zu gewähren und dessen Funktionen (Dashboard, Pinboard, Shop, Forum, Trade Shows, Data Storage, Chat) bereitzustellen. Dies dient dem Informations- und Erfahrungsaustausch und der Verbesserung unserer Zusammenarbeit und unserer Kommunikation sowie der Kommunikation zwischen unseren Partnern.
                        </li>
                        <li class="pl-0">
                            <strong>Art der verarbeiteten Daten</strong><br />
                            Wir verarbeiten folgende Kategorien personenbezogener Daten:
                            <ul class="list-disc list-inside">
                                <li>Kontaktinformationen (z. B. Name, E-Mail-Adresse, Telefonnummer, Position)</li>
                                <li>Unternehmensinformationen (z. B. Firmenname, Firmenadresse)</li>
                                <li>Nutzungsdaten (Login-Zeiten, Aktivitäten im System)</li>
                                <li>Von Ihnen bereitgestellte Inhalte (Forenbeiträge, Chatnachrichten, Pinboard-Einträge, Messe-Einträge, Dateien)</li>
                                <li>IP-Adresse</li>
                            </ul>
                        </li>
                        <li class="pl-0">
                            <strong>Sichtbarkeit Ihrer Daten</strong><br />
                            Bitte beachten Sie, dass bestimmte persönliche Daten für andere Nutzer des Systems sichtbar sein werden:
                            <ul class="list-disc list-inside">
                                <li>Ihr Name und Ihre E-Mail-Adresse werden in Verbindung mit Ihren Beiträgen im Forum angezeigt.</li>
                                <li>Inhalte, die Sie im Forum, Chat, Messen, Datenablage oder Pinboard teilen, sind für andere Systemnutzer sichtbar.</li>
                                <li>Ihr Profil mit grundlegenden Informationen kann von Administratoren unseres Unternehmens eingesehen werden.</li>
                            </ul>
                        </li>
                        <li class="pl-0">
                            <strong>Rechtsgrundlage</strong><br />
                            Die Verarbeitung Ihrer Daten erfolgt auf Grundlage Ihrer Einwilligung gemäß Art. 6 Abs. 1 lit. a DSGVO.
                        </li>
                        <li class="pl-0">
                            <strong>Empfänger der Daten</strong><br />
                            Ihre Daten werden innerhalb unseres Unternehmens nur an die Abteilungen und Personen weitergegeben, die diese zum Umgang und zur Pflege dieser Plattform und zur Erfüllung unserer vertraglichen und gesetzlichen Pflichten benötigen. Wie in Abschnitt 3 beschrieben, sind einige Ihrer Daten für andere Systemnutzer sichtbar.<br />
                            Eine Weitergabe an Dritte erfolgt nicht.
                        </li>
                        <li class="pl-0">
                            <strong>Speicherdauer</strong><br />
                            Wir speichern Ihre Daten in unserem ERP-System im Rahmen unserer gesetzlichen Aufbewahrungsfristen.<br />
                            Inhalte, die Sie im Forum, Chat, Messen, Datenablage oder Pinboard eingestellt und geteilt haben, sind bis zum Löschen für andere Systemnutzer sichtbar.
                        </li>
                        <li class="pl-0">
                            <strong>Ihre Rechte</strong><br />
                            Sie haben das Recht auf Auskunft, Berichtigung und Löschung Ihrer von FireDos gespeicherten personenbezogenen Daten. Zudem haben Sie ein Widerspruchsrecht gegen die Verarbeitung sowie ein Recht auf Datenübertragbarkeit.<br />
                            Inhalte, die Sie im Forum, Chat, Messen, Datenablage oder Pinboard eingestellt und geteilt haben, sind weiterhin für andere Systemnutzer sichtbar, außer Sie löschen diese.
                        </li>
                        <li class="pl-0">
                            <strong>Widerruf der Einwilligung</strong><br />
                            Sie können Ihre Einwilligung jederzeit mit Wirkung für die Zukunft widerrufen. Bitte beachten Sie, dass ein Widerruf die Rechtmäßigkeit der bis zum Widerruf erfolgten Verarbeitung nicht berührt. Im Falle eines Widerrufs können wir Ihnen den Zugang zu dieser Plattform nicht mehr gewähren.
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
                    </ol>`,
        },
        en: {
            title: 'Declaration of Consent for Data Processing on the FireDos Insight Platform',
            content: `<strong>Dear FireDos Partner,</strong><br /><br />
                    We are pleased to welcome you to the FireDos Insight Platform. With this platform, we want to facilitate, improve and make communication between us and between our partners more secure.<br /><br />

                    We expect that all data, messages and comments that you upload on this site are in accordance with FireDos values, the code of conduct and our company policy. In case of violations, we reserve the right to delete passages or complete messages or files and, if necessary, to exclude you from further use of the site.<br /><br />

                    <strong>Before you can use this platform, we ask you to carefully read and agree to the following declaration of consent.</strong>

                    <ol class="list-decimal list-inside mt-4 pl-0">
                        <li class="pl-0">
                            <strong>Purpose of Data Processing</strong><br />
                            We process your personal data to grant you access to our FireDos Insight Platform and provide its functions (Dashboard, Pinboard, Shop, Forum, Trade Shows, Data Storage, Chat). This serves the exchange of information and experience and the improvement of our cooperation and our communication as well as communication between our partners.
                        </li>
                        <li class="pl-0">
                            <strong>Type of Processed Data</strong><br />
                            We process the following categories of personal data:
                            <ul class="list-disc list-inside">
                                <li>Contact information (e.g., name, email address, phone number, position)</li>
                                <li>Company information (e.g., company name, company address)</li>
                                <li>Usage data (login times, system activities)</li>
                                <li>Content provided by you (forum posts, chat messages, pinboard entries, trade show entries, files)</li>
                                <li>IP address</li>
                            </ul>
                        </li>
                        <li class="pl-0">
                            <strong>Visibility of Your Data</strong><br />
                            Please note that certain personal data will be visible to other system users:
                            <ul class="list-disc list-inside">
                                <li>Your name and email address will be displayed in connection with your forum posts.</li>
                                <li>Content you share in the forum, chat, trade shows, data storage, or pinboard is visible to other system users.</li>
                                <li>Your profile with basic information can be viewed by administrators of our company.</li>
                            </ul>
                        </li>
                        <li class="pl-0">
                            <strong>Legal Basis</strong><br />
                            The processing of your data is based on your consent according to Art. 6(1)(a) GDPR.
                        </li>
                        <li class="pl-0">
                            <strong>Recipients of Data</strong><br />
                            Within our company, your data is only shared with departments and persons who need it to manage and maintain this platform and to fulfill our contractual and legal obligations. As described in Section 3, some of your data is visible to other system users.<br />
                            No data is shared with third parties.
                        </li>
                        <li class="pl-0">
                            <strong>Storage Duration</strong><br />
                            We store your data in our ERP system within the framework of our legal retention periods.<br />
                            Content you have posted and shared in the forum, chat, trade shows, data storage, or pinboard remains visible to other system users until deleted.
                        </li>
                        <li class="pl-0">
                            <strong>Your Rights</strong><br />
                            You have the right to access, rectify, and delete your personal data stored by FireDos. You also have the right to object to the processing and the right to data portability.<br />
                            Content you have posted and shared in the forum, chat, trade shows, data storage, or pinboard remains visible to other system users unless you delete it.
                        </li>
                        <li class="pl-0">
                            <strong>Withdrawal of Consent</strong><br />
                            You can withdraw your consent at any time with effect for the future. Please note that withdrawal does not affect the lawfulness of processing based on consent before its withdrawal. In case of withdrawal, we can no longer grant you access to this platform.
                        </li>
                        <li class="pl-0">
                            <strong>Responsible Entity and Contact</strong><br />
                            FireDos GmbH<br />
                            Auf der Kaulbahn 6<br />
                            61200 Wölfersheim<br />
                            Germany<br />
                            Contact details for the Insight Platform:
                            <a href="mailto:marketingteam@firedos.de">marketingteam@firedos.de</a><br /><br />
                            For questions about data protection, please contact:
                            <a href="mailto:datenschutz@firedos.de">datenschutz@firedos.de</a>
                        </li>
                    </ol>`,
        },
    };
</script>

<template>
    <Head title="GDPR" />
    <GuestLayout :max-width-class="'sm:max-w-xl'">
        <div class="flex items-center justify-center">
            <div class="flex flex-col gap-y-6">
                <div class="flex justify-end">
                    <n-radio-group v-model:value="language" name="language">
                        <n-radio value="de">Deutsch</n-radio>
                        <n-radio value="en">English</n-radio>
                    </n-radio-group>
                </div>

                <h1 class="text-2xl font-bold">
                    {{ translations[language].title }}
                </h1>
                <div
                    class="text-sm bg-gray-100 border border-gray-300 px-4 py-6 text-gray-500 prose max-h-[300px] overflow-y-auto max-w-none"
                    v-html="translations[language].content" />

                <n-checkbox v-model:checked="form.gdpr_accepted_at">
                    {{
                        language === 'de'
                            ? 'Ich habe die obenstehenden Informationen zur Kenntnis genommen und willige in die Verarbeitung meiner personenbezogenen und der von mir eingestellten Daten wie beschrieben ein. Mir ist bekannt, dass ich diese Einwilligung jederzeit widerrufen kann.'
                            : 'I have read the above information and consent to the processing of my personal data and the data I have posted as described. I am aware that I can revoke this consent at any time.'
                    }}
                </n-checkbox>

                <n-checkbox v-model:checked="form.gdpr_visible_to_other_users">
                    {{
                        language === 'de'
                            ? 'Ich bin damit einverstanden, dass mein Name und meine E-Mail-Adresse in Verbindung mit meinen Beiträgen für andere Nutzer sichtbar sind.'
                            : 'I agree that my name and email address may be visible to other users in connection with my posts.'
                    }}
                </n-checkbox>

                <n-checkbox v-model:checked="form.gdpr_chats_and_messages">
                    {{
                        language === 'de'
                            ? 'Ich bestätige, dass ich alle von mir eingestellten Inhalte, die ich im Forum, Chat, Messen, Datenablage oder Pinboard eingestellt und geteilt habe, rechtmäßig erworben habe, dass diese frei von Rechten Dritter sind und ich diese rechtmäßig auf der FireDos Insight Plattform einstellen und teilen darf. '
                            : 'I confirm that I have lawfully acquired all content posted by me, and which I have shared in the forum, chat, trade fairs, data storage or pinboard, that it is free of third-party rights and that I may lawfully post and share it on the FireDos Insight platform. '
                    }}
                </n-checkbox>

                <NButton
                    type="primary"
                    :loading="form.processing"
                    :disabled="
                        form.processing ||
                        !form.gdpr_accepted_at ||
                        !form.gdpr_visible_to_other_users ||
                        !form.gdpr_chats_and_messages
                    "
                    @click="accept">
                    {{ language === 'de' ? 'Absenden' : 'Submit' }}
                </NButton>
            </div>
        </div>
    </GuestLayout>
</template>
