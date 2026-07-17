#include<stdio.h>
int binarysearch(int a[] , int begin , int end , int key ){
	if( begin <= end )
	{
		int  mid = (begin + end)/2;
	 	if(a[mid] == key){
			return mid;
	       }
		else if( a[mid] > key){
			return binarysearch(a , begin, mid-1, key);
	       }
		else{
			return binarysearch(a , mid+1,end, key);
              }
       }
	return -1;
}
int main(){
	int n , key ,i,result ;
	int a[100];
	printf("enter the number of elements:");
	scanf("%d",&n);
	
	printf("enter %d sorted element:\n",n);
	for( i=0 ; i < n ; i++){
		scanf("%d",&a[i]);
	}
	printf("enter the element to search:");
	scanf("%d", &key);
	
	result=binarysearch(a, 0, n-1, key);
	
	if(result != -1){
		printf("element is found at index %d\n",result);	
	}
	else{
	printf("element is not found");
       }
       return 0;
}
