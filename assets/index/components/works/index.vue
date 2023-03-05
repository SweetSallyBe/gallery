<template>
  <section :class="$style.component">
    <div :class="$style['container-outer']">
        <h2>Recentste werken</h2>
      <div :class="$style['container-inner']">
        <index-work-grid-card
            v-for="(work, index) in works"
            :work="work"
            :parentId="index"
        />
      </div>
    </div>
  </section>
</template>

<script>
import {randomize} from "@/js/lib.js";
import {getWorks} from "@/js/services/works-services";
import IndexWorksBlock from "@/index/components/works/block";
// import IndexWorkCard from "@/index/components/works/card";
import IndexWorkGridCard from "@/index/components/works/grid-card";

export default {
  name: 'IndexWorks',
  // components: {IndexWorkGridCard, IndexWorkCard, IndexWorksBlock},
  components: {IndexWorkGridCard, IndexWorksBlock},
  data() {
    return {
      works: [],
    }
  },
  async mounted() {
    let response;
    try {
      response = await getWorks(12, 'createdAt', 'asc');
    } catch (e) {
      console.log(e);
    }
    let result = randomize(response.data['hydra:member']);
    this.works = result;
    // console.log(result)
    // return result;
    //
    // let allWorks = [];
    // let newList = [];
    // for (const key in result) {
    //   if (key % 3 === 0) {
    //     newList = [];
    //     allWorks.push(newList);
    //   }
    //   newList.push(result[key]);
    // }
    // this.works = allWorks;
  }
}
</script>

<style lang="scss" module>
.component {
  @apply overflow-hidden text-neutral-700;

  .container-outer {
    @apply container mx-auto px-5 py-2 lg:px-32 lg:pt-24;
    .container-inner {
      @apply -m-1 flex flex-wrap md:-m-2 grid grid-cols-1 md:grid-cols-3;
    }
  }
}
</style>