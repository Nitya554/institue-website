#include <stdio.h>

int findmaxdac(int a[],int begin,int end){
	if (begin == end){
		return a[begin];
	}
	else if(begin+1 == end){
		if(a[begin] >= a[end]){
			return a[begin];
		}
	       else{
		return a[end];
	       }
       }
	else{
		int mid = (begin + end)/2;
		int max1=findmaxdac(a,begin,mid);
		int max2=findmaxdac(a,mid+1,end);
		if(max1 >= max2){
			return max1;
		}
		else{
			return max2;
		}
		
	}       
}
int main(){
	int size,i;
	printf("enter the number of elements in array:");
	scanf("%d",&size);
	int a[size];
	printf("enter %d element:\n",size);
	for(i=0;i<size;i++){
		scanf("%d",&a[i]);
	}
	 int max=findmaxdac(a,0,size-1);
	printf("maximum element is:%d",max);
	return 0;
}
