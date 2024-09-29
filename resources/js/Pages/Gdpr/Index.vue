<script setup lang="ts">
    import { Head, useForm } from '@inertiajs/vue3';
    import { NButton, NCheckbox } from 'naive-ui';
    import GuestLayout from '@/Layouts/GuestLayout.vue';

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
                <h1 class="text-2xl font-bold">GDPR</h1>
                <div class="text-sm text-gray-500 font-semibold">Please accept the GDPR to continue.</div>
                <p class="text-sm text-gray-500 prose max-h-[300px] overflow-y-auto max-w-none">
                    <!-- generate a gdpr lorem ipsum with 500 words -->
                    Lorem, ipsum dolor sit amet consectetur adipisicing elit. A, tempora exercitationem. Saepe labore
                    molestiae vitae aspernatur quo sit delectus, similique qui dolorem esse distinctio, nam nihil nulla
                    eaque iure, expedita neque placeat. Odio quam dolor, saepe ea ad ratione incidunt esse ut pariatur
                    dolores quis, fuga beatae dignissimos odit aut error aliquam iure temporibus aspernatur enim placeat
                    quo recusandae eos. Libero nulla illum obcaecati! Iure autem quibusdam, commodi natus officiis
                    voluptates voluptatem facere quo, eum sapiente minima. Quaerat atque voluptas, expedita sint omnis
                    dignissimos aperiam ut officiis culpa nesciunt ipsam, doloremque, ipsa est corrupti pariatur
                    veritatis ratione sapiente explicabo magnam harum vitae eius dolor. Delectus et assumenda rerum
                    neque natus non consequatur ducimus consequuntur vero in vel cumque optio reprehenderit itaque harum
                    molestias eveniet corrupti quam numquam aspernatur, voluptate illum. Ab enim ratione veritatis
                    optio, tempora pariatur expedita nobis, consequuntur corporis odit esse? Consequuntur libero placeat
                    quae excepturi doloremque porro obcaecati sunt eaque nulla, perferendis distinctio corporis commodi
                    suscipit, quia, nobis illum aliquam officiis facere sint a! Fuga nisi aperiam, totam corporis nulla
                    repellat, cumque officia, ipsum deserunt rem quas assumenda itaque esse aspernatur accusamus facere
                    voluptatem tenetur quod accusantium ipsam iure? Aliquam vel ipsum, nobis magnam nesciunt deleniti
                    vitae sit quos itaque velit nostrum! Impedit facere atque odit laudantium, magni dolorum tempore
                    minima eligendi, dolores laborum deserunt? Nam, blanditiis. Eos minus autem expedita, temporibus
                    libero illo cum voluptatem maiores ea repudiandae esse ex voluptatibus asperiores quasi? Tenetur
                    asperiores accusantium, pariatur labore voluptas consectetur voluptate error non numquam laboriosam
                    perspiciatis cupiditate dolorem consequatur repellendus aspernatur omnis earum repudiandae nemo in
                    impedit facilis doloribus harum culpa? Possimus adipisci accusamus officiis obcaecati delectus
                    voluptatem hic et nemo at. Cumque quo totam officia facere. Quo fuga est laboriosam ab temporibus
                    minus autem vel ipsum neque in totam explicabo placeat eum, unde corrupti id eligendi hic. Excepturi
                    corporis nobis nemo veritatis esse. Vel itaque deleniti sint debitis quas unde, placeat quam
                    deserunt nisi velit architecto vero voluptate aliquid soluta reprehenderit id. Officia similique
                    dolor accusamus eius obcaecati temporibus aliquam itaque, odit reiciendis tempore delectus,
                    laboriosam cupiditate facere, nesciunt incidunt repellat aliquid exercitationem. Optio quisquam ea
                    vitae distinctio ducimus maxime nulla culpa qui facere at earum veniam aliquid suscipit a eveniet,
                    voluptas excepturi placeat eius animi? Itaque quos illum, quasi, ab libero voluptatibus labore
                    officiis molestiae repellendus nihil cupiditate perspiciatis harum, assumenda fuga eaque fugiat
                    eveniet eum. Ipsum natus excepturi minima? Iusto, iste. Ipsa, explicabo sed. Ea nam inventore velit
                    explicabo reprehenderit. Vitae doloribus quaerat nesciunt suscipit similique, accusamus dolore
                    velit! Fugiat repellat numquam reiciendis assumenda perferendis aspernatur eos laudantium, esse quia
                    quo minus quod facere, corporis temporibus. Debitis voluptatem, quidem ex temporibus soluta odit ea
                    libero deleniti, molestias quaerat tenetur dignissimos eaque sunt inventore magnam. Nam, recusandae
                    vel deserunt ducimus, cum iste ad fugiat exercitationem blanditiis, ex veniam culpa quasi tenetur
                    labore fuga dolore ullam atque cupiditate! Error commodi obcaecati voluptate iste corporis, sapiente
                    laudantium, sunt adipisci saepe laborum quasi hic temporibus culpa ab? Ratione aliquam tempora
                    sapiente hic ut soluta suscipit modi possimus.
                </p>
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
