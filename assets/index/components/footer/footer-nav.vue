<template>
  <div class="w-full lg:w-4/12 px-4 ml-auto">
    <span class="block uppercase text-gray-600 text-sm font-semibold mb-2">{{ link.text }}</span>
    <ul class="list-unstyled">
      <footer-nav-item
          v-for="url in link.urls"
          :url="url"
      />
    </ul>
  </div>
</template>
<script>
import FooterNavItem from "@/index/components/footer/footer-nav-item";

export default {
  name: 'FooterNav',
  components: {FooterNavItem},
  props: {
    link: {
      type: Object,
      required: true,
    }
  }
}
</script>