#include <stdio.h>

// Recursive linear search function
int linearsearch(int arr[], int size, int target, int index) {
    if (index >= size) {
        return -1; // Base case: target not found
    }

    if (arr[index] == target) {
        return index; // Target found
    }

    return linearsearch(arr, size, target, index + 1); // Recursive call
}

int main(){
	int key,size,i;
	printf("enter the number of elements in array:");
	scanf("%d",&size);
	int arr[size];
	printf("enter %d element:\n",size);
	for(i=0;i<size;i++){
		scanf("%d",&arr[i]);
	}
	
	printf("enter the searching element:");
	scanf("%d",&key);
	
	int result=linearsearch(arr,size,key,0);
	if(result !=-1){
		printf("element %d found at index %d\n",key,result);
	}
	else{
		printf("element %d not found in array\n",key);
	}
	return 0;
}
