<div x-data="{
        commandItems: [],
        commandItemsFiltered: [],
        commandItemActive: null,
        commandItemSelected: null,
        commandId: $id('command'),
        commandSearch: '',
        commandSearchIsEmpty() {
            return this.commandSearch.length == 0;
        },
        commandItemIsActive(item) {
            return this.commandItemActive && this.commandItemActive.value==item.value;
        },
        commandItemActiveNext(){
            let index = this.commandItemsFiltered.indexOf(this.commandItemActive);
            if(index < this.commandItemsFiltered.length-1){
                this.commandItemActive = this.commandItemsFiltered[index+1];
                this.commandScrollToActiveItem();
            }
        },
        commandItemActivePrevious(){
            let index = this.commandItemsFiltered.indexOf(this.commandItemActive);
            if(index > 0){
                this.commandItemActive = this.commandItemsFiltered[index-1];
                this.commandScrollToActiveItem();
            }
        },
        commandScrollToActiveItem(){
            if(this.commandItemActive){
                activeElement = document.getElementById(this.commandItemActive.value + '-' + this.commandId)
                if(!activeElement) return;
                
                newScrollPos = (activeElement.offsetTop + activeElement.offsetHeight) - this.$refs.commandItemsList.offsetHeight;
                if(newScrollPos > 0){
                    this.$refs.commandItemsList.scrollTop=newScrollPos;
                } else {
                    this.$refs.commandItemsList.scrollTop=0;
                }
            }
        },
        commandSearchItems() {
            if(!this.commandSearchIsEmpty()){
                searchTerm = this.commandSearch.replace(/\*/g, '').toLowerCase();
                this.commandItemsFiltered = this.commandItems.filter(item => item.title.toLowerCase().startsWith(searchTerm));
                
                this.commandScrollToActiveItem();
            } else {
                this.commandItemsFiltered = this.commandItems.filter(item => item.default);
            }
            this.commandItemActive = this.commandItemsFiltered[0];
        },
        commandShowCategory(item, index){
            if(index == 0) return true;
            if(typeof this.commandItems[index-1] === 'undefined') return false;
            return item.category != this.commandItems[index-1].category;
        },
        commandCategoryCapitalize(string){
            return string.charAt(0).toUpperCase() + string.slice(1);
        },
        commandItemsReorganize(){
            commandItemsOriginal = this.commandItems;
            keys = Object.keys(this.commandItems);
            this.commandItems = [];
            keys.forEach((key, index) => {
                for(i=0; i<commandItemsOriginal[key].length; i++){
                    commandItemsOriginal[key][i].category = key;
                    this.commandItems.push( commandItemsOriginal[key][i] );
                }
            });
        },
        initCommand() {
            this.commandItems = {{ json_encode(array_merge($suggestions, $settings)) }};
            this.commandItemsReorganize();
            this.commandSearchItems();
        }
    }"
    x-init="
        initCommand();
        $watch('commandSearch', value => commandSearchItems());
        $watch('commandItemSelected', function(item){
            if(item){
                console.log('item:', item);
            }
        });
    "
    @keydown.down="event.preventDefault(); commandItemActiveNext();"
    @keydown.up="event.preventDefault(); commandItemActivePrevious()"
    @keydown.enter="commandItemSelected=commandItemActive;"
    {{ $attributes->merge(['class' => 'flex min-h-[370px] justify-center w-full max-w-xl items-start ' . $class]) }}
    x-cloak>
    <div class="flex flex-col w-full h-full overflow-hidden bg-white border rounded-lg shadow-md">
        <div class="flex items-center px-3 border-b">
            <svg class="w-4 h-4 mr-0 text-neutral-400 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" x2="16.65" y1="21" y2="16.65"></line></svg>
            <input type="text" x-ref="commandInput" x-model="commandSearch" class="flex w-full px-2 py-3 text-sm bg-transparent border-0 rounded-md outline-none focus:outline-none focus:ring-0 focus:border-0 placeholder:text-neutral-400 h-11 disabled:cursor-not-allowed disabled:opacity-50" placeholder="{{ $placeholder }}" autocomplete="off" autocorrect="off" spellcheck="false">
        </div>
        <div x-ref="commandItemsList" class="max-h-[320px] overflow-y-auto overflow-x-hidden">
            <template x-for="(item, index) in commandItemsFiltered" :key="'item-' + index">

                <div class="pb-1 space-y-1">
                    <template x-if="commandShowCategory(item, index)">
                        <div class="px-1 overflow-hidden text-gray-700">
                            <div class="px-2 py-1 my-1 text-xs font-medium text-neutral-500" x-text="commandCategoryCapitalize(item.category)"></div>
                        </div>
                    </template>
                    
                    <template x-if="(item.default && commandSearchIsEmpty()) || !commandSearchIsEmpty()">
                        <div class="px-1">
                            <div :id="item.value + '-' + commandId" @click="commandItemSelected=item" @mousemove="commandItemActive=item" :class="{ 'bg-neutral-100 text-gray-900' : commandItemIsActive(item) }" class="relative flex cursor-default select-none items-center rounded-sm px-2 py-1.5 text-sm outline-none data-[disabled]:pointer-events-none data-[disabled]:opacity-50">
                                <span x-html="item.icon"></span>
                                <span x-text="item.title"></span>
                                <template x-if="item.right">
                                    <span class="ml-auto text-xs tracking-widest text-muted-foreground" x-text="item.right"></span>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>

            </template>
        </div>
    </div>
</div>